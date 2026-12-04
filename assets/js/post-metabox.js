(function ($) {
  'use strict';

  $(document).on('click', '#as-gallery-pick', function (e) {
    e.preventDefault();

    var input = $('#zheyan_gallery_input');
    var list = $('#as-gallery-list');
    var ids = (input.val() || '').split(',').filter(Boolean);

    var frame = wp.media({
      title: '选择作品图片',
      button: { text: '加入图库' },
      multiple: true
    });

    frame.on('open', function () {
      var selection = frame.state().get('selection');
      ids.forEach(function (id) {
        var attachment = wp.media.attachment(id);
        attachment.fetch();
        selection.add(attachment);
      });
    });

    frame.on('select', function () {
      var selection = frame.state().get('selection');
      selection.each(function (attachment) {
        var data = attachment.toJSON();
        var id = String(data.id);
        if (ids.indexOf(id) === -1) {
          ids.push(id);
        }
        if (list.find('[data-id="' + id + '"]').length === 0) {
          var url = data.thumbnail || data.url || '';
          list.append(
            '<span class="as-gallery-item" data-id="' + id + '">' +
              '<img src="' + url + '" alt="">' +
              '<button type="button" class="as-gallery-remove" data-id="' + id + '" aria-label="移除">×</button>' +
            '</span>'
          );
        }
      });
      input.val(ids.join(','));
    });

    frame.open();
  });

  $(document).on('click', '.as-gallery-remove', function (e) {
    e.preventDefault();
    var id = String($(this).data('id'));
    $(this).closest('.as-gallery-item').remove();
    var input = $('#zheyan_gallery_input');
    var ids = (input.val() || '').split(',').filter(function (value) {
      return value && value !== id;
    });
    input.val(ids.join(','));
  });
})(jQuery);
