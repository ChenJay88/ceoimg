<?php
/**
 * S3 兼容对象存储客户端（Cloudflare R2 / AWS S3 / MinIO / 阿里云 OSS / 腾讯云 COS）
 * 纯 PHP 实现 AWS Signature V4 签名，无第三方依赖，仅需 curl 扩展。
 *
 * 配置（config/config.php）：
 *   s3_status       1 开启
 *   s3_endpoint     如 https://<account_id>.r2.cloudflarestorage.com
 *   s3_bucket       桶名
 *   s3_access_key / s3_secret_key
 *   s3_region       R2 填 auto，AWS 填区域名
 *   s3_public_url   公开访问域名（R2 自定义域或 r2.dev），末尾不加 /
 *   s3_path_style   1 路径风格（R2/MinIO 推荐），0 虚拟主机风格
 */
class S3Storage
{
    private $endpoint;
    private $bucket;
    private $accessKey;
    private $secretKey;
    private $region;
    private $pathStyle;

    public function __construct(array $config)
    {
        $this->endpoint = rtrim((string)($config['s3_endpoint'] ?? ''), '/');
        $this->bucket = (string)($config['s3_bucket'] ?? '');
        $this->accessKey = (string)($config['s3_access_key'] ?? '');
        $this->secretKey = (string)($config['s3_secret_key'] ?? '');
        $this->region = (string)($config['s3_region'] ?? 'auto') ?: 'auto';
        $this->pathStyle = !isset($config['s3_path_style']) || (int)$config['s3_path_style'] === 1;
    }

    public function isConfigured()
    {
        return $this->endpoint !== '' && $this->bucket !== ''
            && $this->accessKey !== '' && $this->secretKey !== '';
    }

    /** 上传本地文件到对象键 $key，成功返回 true */
    public function putObject($key, $localFile)
    {
        if (!is_file($localFile)) return false;
        $mime = function_exists('mime_content_type') ? (mime_content_type($localFile) ?: 'application/octet-stream') : 'application/octet-stream';
        $body = file_get_contents($localFile);
        if ($body === false) return false;
        $status = $this->request('PUT', $key, $body, array('Content-Type' => $mime));
        return $status >= 200 && $status < 300;
    }

    /** 删除对象，成功（含不存在）返回 true */
    public function deleteObject($key)
    {
        $status = $this->request('DELETE', $key, '');
        return $status === 204 || $status === 200 || $status === 404;
    }

    /** 服务端复制（重命名用） */
    public function copyObject($srcKey, $dstKey)
    {
        $status = $this->request('PUT', $dstKey, '', array(
            'x-amz-copy-source' => '/' . $this->bucket . '/' . $this->encodeKey($srcKey),
        ));
        return $status >= 200 && $status < 300;
    }

    public function headObject($key)
    {
        return $this->request('HEAD', $key, '') === 200;
    }

    private function encodeKey($key)
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim((string)$key, '/'))));
    }

    private function request($method, $key, $body, array $extraHeaders = array())
    {
        if (!$this->isConfigured() || !function_exists('curl_init')) return 0;

        $key = ltrim((string)$key, '/');
        $parts = parse_url($this->endpoint);
        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? '';
        if (!empty($parts['port'])) $host .= ':' . $parts['port'];

        if ($this->pathStyle) {
            $uri = '/' . $this->bucket . '/' . $this->encodeKey($key);
            $url = $scheme . '://' . $host . $uri;
        } else {
            $uri = '/' . $this->encodeKey($key);
            $host = $this->bucket . '.' . $host;
            $url = $scheme . '://' . $host . $uri;
        }

        $now = gmdate('Ymd\THis\Z');
        $date = gmdate('Ymd');
        $payloadHash = hash('sha256', $body);

        $headers = array_merge(array(
            'host' => $host,
            'x-amz-content-sha256' => $payloadHash,
            'x-amz-date' => $now,
        ), array_change_key_case($extraHeaders, CASE_LOWER));
        ksort($headers);
        $canonicalHeaders = '';
        foreach ($headers as $k => $v) $canonicalHeaders .= $k . ':' . trim($v) . "\n";
        $signedHeaders = implode(';', array_keys($headers));

        $canonicalRequest = implode("\n", array(
            $method, $uri, '', $canonicalHeaders, $signedHeaders, $payloadHash,
        ));
        $scope = $date . '/' . $this->region . '/s3/aws4_request';
        $stringToSign = implode("\n", array(
            'AWS4-HMAC-SHA256', $now, $scope, hash('sha256', $canonicalRequest),
        ));
        $kDate = hash_hmac('sha256', $date, 'AWS4' . $this->secretKey, true);
        $kRegion = hash_hmac('sha256', $this->region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $curlHeaders = array(
            'Authorization: AWS4-HMAC-SHA256 Credential=' . $this->accessKey . '/' . $scope
                . ', SignedHeaders=' . $signedHeaders . ', Signature=' . $signature,
            'x-amz-content-sha256: ' . $payloadHash,
            'x-amz-date: ' . $now,
        );
        foreach ($extraHeaders as $k => $v) $curlHeaders[] = $k . ': ' . $v;

        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $curlHeaders,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 15,
        ));
        if ($method === 'PUT' && $body !== '') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return $status;
    }
}

/**
 * S3 同步入口，与 any_upload() 的 FTP 逻辑并行：
 * upload 上传 / delete 同步删除 / rename 复制后删源。
 * 对象键与本地相对路径一致（如 i/2026/12/13/xxx.jpg），
 * 公开域名 s3_public_url + /i/... 即可直链访问。
 */
function s3_sync($remoteFile = null, $localFile = null, $way = 'upload')
{
    global $config;
    if (empty($config['s3_status'])) return null;
    require_once __DIR__ . '/S3Storage.php';
    $s3 = new S3Storage($config);
    if (!$s3->isConfigured()) return null;

    $key = ltrim((string)$remoteFile, '/');
    switch ($way) {
        case 'upload':
            $ok = $s3->putObject($key, (string)$localFile);
            if ($ok && !empty($config['s3_complete_del_local'])) {
                @unlink((string)$localFile);
            }
            return $ok;
        case 'delete':
            if (isset($config['s3_delloc_sync']) && (int)$config['s3_delloc_sync'] === 0) return true;
            return $s3->deleteObject($key);
        case 'rename':
            // any_upload 约定：$remoteFile 为源路径，$localFile 为新路径
            $newKey = ltrim((string)$localFile, '/');
            if ($s3->copyObject($key, $newKey)) {
                return $s3->deleteObject($key);
            }
            return false;
    }
    return null;
}
