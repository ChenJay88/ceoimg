/**
 * 来自于copy_btn.js
 * 简单图床-复制链接
 * 2023-04-20
 * @param {*} copyID  传入的ID
 * @param {*} loadClass 传入的class
 */
function uploadCopy(copyID, loadClass) {
    var copyVal = document.getElementById(copyID);
    copyVal.select();

    // 复制内容为空时的提示
    if (copyVal.value.length === 0) { new $.zui.Messager("复制内容为空", { type: "danger", icon: "bell" }).show(); return; }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(copyVal.value).then(function () {
            //success
            new $.zui.Messager("复制成功", { type: "primary", icon: "ok-sign" }).show();
        }, function () {
            //fail
            new $.zui.Messager("复制失败, 请手动复制", { type: "danger", icon: "bell" }).show();
        });
    } else {
        if (document.execCommand('copy', false, null)) {
            //success
            new $.zui.Messager("复制成功", { type: "primary", icon: "ok-sign" }).show();
        } else {
            //fail
            new $.zui.Messager("复制失败, 请手动复制", { type: "danger", icon: "bell" }).show();
        }
    }

    // 复制按钮状态
    var $btn = $(loadClass);
    $btn.addClass('btn-success');
    // $btn.addClass('btn-success load-indicator loading');
    $btn.remove('data-toggle data-original-title');
    $btn.button('loading');
    // 此处使用 setTimeout 来模拟复杂功能逻辑
    setTimeout(function () {
        $btn.removeClass('btn-success');
        // $btn.removeClass('btn-success load-indicator loading');
        $btn.button('reset');
    }, 666);
}

/* 粘贴上传由首页上传队列统一处理（index.php），此处不再重复监听，避免一次粘贴上传两次 */

/** 检测浏览器是否支持cookie */
if (navigator.cookieEnabled === false) {
    new $.zui.Messager('浏览器不支持cookie, 无法保存登录信息', { type: 'black', icon: 'bell', time: 4500, placement: 'top' }).show();
    console.log('浏览器不支持cookie');
}

/** 检测浏览器是否支持本地存储 */
if ($.zui.store.enable === false) {
    new $.zui.Messager('浏览器不支持本地存储, 无法保存上传历史记录', { icon: 'bell', time: 4000, type: 'primary', placement: 'top' }).show();
    console.log('浏览器不支持本地存储');
}

/** 
 * javascript parseUrl函数解析url获取网址url参数 
 * https://www.cnblogs.com/lazb/p/10144471.html
 * 使用示例：
 * var myURL = parseURL('http://abc.com:8080/dir/index.html?id=255&m=hello#top');
 * myURL.file; // = 'index.html'
 * myURL.hash; // = 'top'
 * myURL.host; // = 'abc.com'
 * myURL.query; // = '?id=255&m=hello'
 * myURL.params; // = Object = { id: 255, m: hello }
 * myURL.path; // = '/dir/index.html'
 * myURL.segments; // = Array = ['dir', 'index.html']
 * myURL.port; // = '8080'
 * myURL.protocol; // = 'http'
 * myURL.source; // = 'http://abc.com:8080/dir/index.html?id=255&m=hello#top'
*/
function parseURL(url) {
    var a = document.createElement('a');
    a.href = url;
    return {
        source: url,
        protocol: a.protocol.replace(':', ''),
        host: a.hostname,
        port: a.port,
        query: a.search,
        params: (function () {
            var ret = {},
                seg = a.search.replace(/^\?/, '').split('&'),
                len = seg.length, i = 0, s;
            for (; i < len; i++) {
                if (!seg[i]) { continue; }
                s = seg[i].split('=');
                ret[s[0]] = s[1];
            }
            return ret;
        })(),
        file: (a.pathname.match(/\/([^\/?#]+)$/i) || [, ''])[1],
        hash: a.hash.replace('#', ''),
        path: a.pathname.replace(/^([^\/])/, '/$1'),
        relative: (a.href.match(/tps?:\/\/[^\/]+(.+)/) || [, ''])[1],
        segments: a.pathname.replace(/^\//, '').split('/')
    };
}

/**
 * jQuery 读取文件 readTxt('../admin/version.php');
 * @param {*} filePath 
 */
function readTxt(filePath = '../admin/version.php') {
    $.get(filePath, function (data) {
        var lines = data.split("\n"); //按行读取
        $.each(lines, function (i, v) {
            console.log(v);
        });
    });
}
