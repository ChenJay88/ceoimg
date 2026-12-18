<?php
require_once __DIR__ . '/app/header.php';
/** 顶部广告 */
if ($config['ad_top']) echo $config['ad_top_info'];
/** 检查登陆 */
mustLogin();
?>
<div class="ceo-hero">
  <h1>传图片，拿直链</h1>
  <p>拖进来 / Ctrl+V 粘贴 → 上传 → 复制链接，<?php echo empty($config['mustLogin']) ? '免注册' : '登录后上传'; ?> · 单张最大 <?php echo round($config['maxSize']/1048576); ?>MB</p>
</div>
<div class="ceo-features">
  <div class="ceo-feature"><strong><?php echo empty($config['mustLogin']) ? '免注册' : '登录上传'; ?></strong><span><?php echo empty($config['mustLogin']) ? '打开就能传' : '账号登录后使用'; ?></span></div>
  <div class="ceo-feature"><strong><?php echo round($config['maxSize']/1048576); ?>MB</strong><span>单张上限</span></div>
  <div class="ceo-feature"><strong>全球加速</strong><span>CDN 分发</span></div>
  </div>
<div class="col-md-12">
  <div id='upShowID' style="--ceo-max-files:'<?php echo (int) $config['maxUploadFiles']; ?>'" class="uploader col-md-12 clo-xs-12" data-ride="uploader" data-url="<?php echo $config['domain']; ?>/app/upload.php">
    <div class="uploader-message text-center">
      <div class="content"></div>
      <button type="button" class="close">x</button>
    </div>
    <div class="uploader-files file-list file-list-lg file-rename-by-click" data-drag-placeholder="拖拽图片到这里，或点击选择，或 Ctrl+V 粘贴上传" style="min-height: 188px; border-style: dashed;"></div>
    <div class="uploader-actions">
      <button type="button" class="btn btn-link uploader-btn-browse"><i class="icon icon-plus"></i> 选择文件</button>
      <button type="button" class="btn btn-link uploader-btn-start"><i class="icon icon-cloud-upload"></i> 开始上传</button>
      <button type="button" class="btn btn-link uploader-btn-stop"><i class="icon icon-pause"></i> 暂停上传</button>
      <button type="button" class="btn btn-link" id="btnResetUpload"><i class="icon icon-refresh"></i> 重置</button>
      <div class="uploader-status pull-right text-muted hidden-xs"></div>
      <div class="uploader-status pull-right text-muted col-xs-12 text-ellipsis visible-xs"></div>
    </div>
  </div>
  <div class="col-md-12 clo-xs-12">
    <ul class="nav nav-tabs">
      <li <?php if ($config['upload_first_show'] == 1) echo 'class="active"'; ?> data-toggle="tooltip" title="图片直链">
        <a href="#" data-target="#tab2Content1" data-toggle="tab"><i class="icon icon-picture"></i><span class="tab-label">直链</span></a>
      </li>
      <li <?php if ($config['upload_first_show'] == 2) echo 'class="active"'; ?> data-toggle="tooltip" title="论坛代码">
        <a href="#" data-target="#tab2Content2" data-toggle="tab"><i class="icon icon-chat"></i><span class="tab-label">论坛代码</span></a>
      </li>
      <li <?php if ($config['upload_first_show'] == 3) echo 'class="active"'; ?> data-toggle="tooltip" title="Markdown">
        <a href="#" data-target="#tab2Content3" data-toggle="tab"><i class="icon icon-code"></i><span class="tab-label">Markdown</span></a>
      </li>
      <li <?php if ($config['upload_first_show'] == 4) echo 'class="active"'; ?> data-toggle="tooltip" title="HTML链接">
        <a href="#" data-target="#tab2Content4" data-toggle="tab"><i class="icon icon-html5"></i><span class="tab-label">HTML</span></a>
      </li>
      <li <?php if ($config['upload_first_show'] == 5) echo 'class="active"'; ?> data-toggle="tooltip" title="缩略图">
        <a href="#" data-target="#tab2Content5" data-toggle="tab"><i class="icon icon-camera"></i><span class="tab-label">缩略图</span></a>
      </li>
      <li <?php if ($config['upload_first_show'] == 6) echo 'class="active"';
          if ($config['show_user_hash_del'] == 0) echo 'style="display:none;"' ?> data-toggle="tooltip" title="删除链接">
        <a href="#" data-target="#tab2Content6" data-toggle="tab"><i class="icon icon-trash"></i><span class="tab-label">删除链接</span></a>
      </li>
    </ul>
    <div class="tab-content" style="text-align:right;">
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 1) echo 'active in';  ?>" id="tab2Content1">
        <textarea class="form-control" rows="5" id="links" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnLinks" onclick="uploadCopy('links','.btnLinks')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 2) echo 'active in'; ?>" id="tab2Content2">
        <textarea class="form-control" rows="5" id="bbscode" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnBbscode" onclick="uploadCopy('bbscode','.btnBbscode')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 3) echo 'active in'; ?>" id="tab2Content3">
        <textarea class="form-control" rows="5" id="markdown" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnMarkDown" onclick="uploadCopy('markdown','.btnMarkDown')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 4) echo 'active in';  ?>" id="tab2Content4">
        <textarea class="form-control" rows="5" id="html" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnHtml" onclick="uploadCopy('html','.btnHtml')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 5) echo 'active in';  ?>" id="tab2Content5">
        <textarea class="form-control" rows="5" id="thumb" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnThumb" onclick="uploadCopy('thumb','.btnThumb')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
      <div class="tab-pane fade <?php if ($config['upload_first_show'] == 6) echo 'active in';  ?>" id="tab2Content6">
        <textarea class="form-control" rows="5" id="del" readonly placeholder="上传后链接显示在这里"></textarea>
        <button class="btn btn-primary" data-toggle="tooltip" data-original-title="刷新" style="margin-top:5px;" onclick="location.reload()"><i class="icon icon-refresh"></i><span class="btn-label">刷新</span></button>
        <button class="btn btn-primary btnDel" onclick="uploadCopy('del','.btnDel')" data-toggle="tooltip" data-original-title="复制" data-loading-text="已复制" style="margin-top:5px;"><i class="icon icon-copy"></i><span class="btn-label">复制</span></button>
      </div>
    </div>
  </div>

</div>
<link rel="stylesheet" href="<?php static_cdn(); ?>/public/static/zui/lib/uploader/zui.uploader.min.css">
<script type="application/javascript" src="<?php static_cdn(); ?>/public/static/zui/lib/uploader/zui.uploader.min.js"></script>
<script type="application/javascript" src="<?php static_cdn(); ?>/public/static/EasyImage.js"></script>
<script>
  // 上传控制
  $('#upShowID').uploader({
    // 自动上传
    autoUpload: false,
    // 文件上传提交地址
    url: './app/upload.php',
    // 最大支持的上传文件
    max_file_size: <?php echo $config['maxSize']; ?>,
    // 分片上传 0为不分片 分片容易使图片上传失败
    chunk_size: <?php echo $config['chunks']; ?>,
    // 点击文件列表上传文件
    browseByClickList: true,
    // flash 上传组件地址
    flash_swf_url: '<?php static_cdn(); ?>/public/static/zui/lib/uploader/Moxie.swf',
    // silverlight 上传组件地址
    flash_swf_url: '<?php static_cdn(); ?>/public/static/zui/lib/uploader/Moxie.xap',
    // sign
    multipart_params: {
      'sign': new Date().getTime() / 1000 | 0,
    },
    // 预览图尺寸
    previewImageSize: {
      'width': 80,
      'height': 80
    },
    // 上传格式过滤
    filters: { // 只允许上传图片或图标（.ico）
      mime_types: [{
          title: '图片',
          extensions: '<?php echo $config['extensions']; ?>'
        }
      ],
      prevent_duplicates: true
    },
    // 限制文件上传数目
    limitFilesCount: <?php echo $config['maxUploadFiles']; ?>,
    // 移除文件进行确认
    deleteConfirm: true,
    // 重置上传失败的文件
    autoResetFails: true,
    // 当文件上传进度发送变化时触发，此回调函数会在上传文件的过程中反复触发
    onUploadProgress: function(file) {
      NProgress.configure({
        barColor: '<?php echo $config['NProgress_Progress']; ?>'
      });
      NProgress.set(0)
      NProgress.set(file.percent / 100)
    },
    // 显示上传成功消息
    uploadedMessage: '已上传 {uploaded} 个文件，{failed} 个文件上传失败',
    // 当启用分片上传选项后，每个文件片段上传完成时触发
    onChunkUploaded: function(file, responseObject) {
      NProgress.set(responseObject.offset / responseObject.total);
    },
    <?php echo imgRatio(); ?>,
    responseHandler: function(responseObject, file) {
      var obj = JSON.parse(responseObject.response); //由JSON字符串转换为JSON对象
      console.log(file); // 输出上传log
      console.log(obj); // 输出回传log
      if (obj.code === 200) {
        $("#links").val($("#links").val() + obj.url + "\r\n");
        $("#bbscode").val($("#bbscode").val() + "[img]" + obj.url + "[/img]\r\n");
        $("#markdown").val($("#markdown").val() + "![" + obj.srcName + "](" + obj.url + ")\r\n");
        $("#html").val($("#html").val() + '&lt;img src="' + obj.url + '" alt="' + obj.srcName + '" /&gt;\r\n');
        $("#thumb").val($("#thumb").val() + obj.thumb + "\r\n");
        $("#del").val($("#del").val() + obj.del + "\r\n");

        // 上传成功提示
        new $.zui.Messager(obj.srcName + " 上传成功", {
          type: "primary",
          placement: 'top',
          time: 2000,
          icon: "check"
        }).show();

        try { // 储存上传历史
          console.log('history localStorage success');
          $.zui.store.set(obj.srcName, obj)
        } catch (err) {
          // 失败提示
          $.zui.messager.show('存储上传记录失败' + err, {
            icon: 'bell',
            time: 4000,
            type: 'danger',
            placement: 'top'
          });
          console.log('localStorage failed:' + err);
        }
      } else {
        // 上传失败提示
        new $.zui.Messager(obj.message, {
          type: "danger",
          placement: 'top',
          time: 4000,
          icon: "times"
        }).show();
        return;
      }
    },
  });


  // Ctrl+V 粘贴上传：剪贴板里的图片直接加入上传队列并自动开始上传
  document.addEventListener('paste', function(e) {
    var tag = (e.target && e.target.tagName) || '';
    if (tag === 'INPUT' || tag === 'TEXTAREA' || (e.target && e.target.isContentEditable)) return;
    var cd = e.clipboardData || window.clipboardData;
    if (!cd) return;
    var files = [];
    if (cd.files && cd.files.length) {
      for (var i = 0; i < cd.files.length; i++) {
        if (cd.files[i].type.indexOf('image/') === 0) files.push(cd.files[i]);
      }
    } else if (cd.items) {
      for (var j = 0; j < cd.items.length; j++) {
        if (cd.items[j].kind === 'file' && cd.items[j].type.indexOf('image/') === 0) {
          var f = cd.items[j].getAsFile();
          if (f) files.push(f);
        }
      }
    }
    if (!files.length) return;
    e.preventDefault();
    var up = $('#upShowID').data('zui.uploader');
    var pl = up && up.plupload;
    if (!pl || !pl.addFile) return;
    var added = 0;
    files.forEach(function(file, idx) {
      var ext = (file.type.split('/')[1] || 'png').replace('jpeg', 'jpg').replace('+xml', '');
      var name = file.name;
      if (!name || /^image\.(png|jpe?g|gif|webp|bmp)$/i.test(name)) {
        var d = new Date();
        var pad = function(n) { return (n < 10 ? '0' : '') + n; };
        name = 'paste-' + d.getFullYear() + pad(d.getMonth() + 1) + pad(d.getDate()) +
               '-' + pad(d.getHours()) + pad(d.getMinutes()) + pad(d.getSeconds()) +
               (files.length > 1 ? '-' + (idx + 1) : '') + '.' + ext;
        try { file = new File([file], name, {type: file.type}); } catch (err) {}
      }
      pl.addFile(file);
      added++;
    });
    if (added) {
      new $.zui.Messager('已粘贴 ' + added + ' 张图片，开始上传', {
        type: 'primary', placement: 'top', time: 2000, icon: 'paste'
      }).show();
      setTimeout(function() { try { pl.start(); } catch (err) {} }, 100);
    }
  });

  // 重置：清空上传队列与全部链接文本框，不刷新页面即可重新上传
  $('#btnResetUpload').on('click', function() {
    var up = $('#upShowID').data('zui.uploader');
    if (up) {
      try { if (up.stop) up.stop(); } catch (e) {}
      try {
        var pl = up.plupload;
        if (pl) {
          if (pl.stop) pl.stop();
          if (pl.splice) pl.splice();
          else if (pl.files) pl.files.slice().forEach(function(f) { pl.removeFile(f); });
          if (pl.refresh) pl.refresh();
        }
      } catch (e) {}
      try { if (up.$list) up.$list.empty(); } catch (e) {}
      try { up.lastUploadedCount = 0; } catch (e) {}
    }
    $('#links,#bbscode,#markdown,#html,#thumb,#del').val('');
    $('.uploader-status').empty();
    new $.zui.Messager('已重置，可以重新上传', {
      type: "primary",
      placement: 'top',
      time: 2000,
      icon: "refresh"
    }).show();
  });
</script>
<?php
/** 环境检测 */
require_once APP_ROOT . '/app/check.php';
/** 底部广告 */
if ($config['ad_bot']) echo $config['ad_bot_info'];
/** 引入底部 */
require_once __DIR__ . '/app/footer.php';
