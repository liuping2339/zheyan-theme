(function ($) {
  'use strict';

  var L = window.ZheYanThemeAdmin || {};

  /* ---------- Color pickers ---------- */
  $('.as-color').wpColorPicker();

  /* ---------- Media picker ---------- */
  var mediaTarget = null;

  $(document).on('click', '.as-pick-image', function (e) {
    e.preventDefault();
    mediaTarget = $(this).closest('.as-row, .as-image-field');

    if (mediaTarget.length === 0) {
      return;
    }

    var input = mediaTarget.find('.as-image-input');
    var current = input.val() || '';
    // If the current value is a built-in short name, don't preselect it.
    var frame = wp.media({
      title: L.selectImage || '选择图片',
      button: { text: L.useImage || '使用这张图片' },
      multiple: false
    });

    frame.on('select', function () {
      var attachment = frame.state().get('selection').first().toJSON();
      var url = attachment.url || '';
      input.val(url).trigger('change');
    });

    frame.open();
  });

  /* ---------- Live image preview ---------- */
  $(document).on('change', '.as-image-input', function () {
    var value = $(this).val();
    var container = $(this).closest('.as-row, .as-image-field');
    var preview = container.find('.as-image-preview');
    if (preview.length && value) {
      preview.attr('src', value);
    }
  });

  /* ---------- Renumber a repeater's input names ---------- */
  function renumber(type) {
    $('#as-repeater-' + type).find('.as-row').each(function (index) {
      $(this).find('input, select, textarea').each(function () {
        var name = $(this).attr('name');
        if (name) {
          $(this).attr('name', name.replace(/\[(series|works|gallery)\]\[\d+\]/, '[' + type + '][' + index + ']'));
        }
      });
      $(this).attr('data-index', index);
    });
  }

  /* ---------- Add a new row ---------- */
  $(document).on('click', '.as-add-row', function () {
    var type = $(this).data('type');
    var $repeater = $('#as-repeater-' + type);
    var $rows = $repeater.find('.as-row');
    var index = $rows.length;

    if ($rows.length === 0) {
      window.alert('无法添加：请先保存当前设置以初始化模板。');
      return;
    }

    var $clone = $rows.last().clone(true);
    $clone.find('input[type="text"]').val('');
    $clone.find('input[type="checkbox"]').prop('checked', false);
    $clone.find('.as-image-preview').attr('src', '');
    $clone.find('.as-row-title').text('新项目');

    // Give the new row empty name indexes; renumber fixes them below.
    $clone.find('input, select, textarea').each(function () {
      var name = $(this).attr('name');
      if (name) {
        $(this).attr('name', name.replace(/\[(\d+)\]/, '[' + index + ']'));
      }
    });

    $repeater.append($clone);
    renumber(type);
    $clone.find('input[type="text"]').first().trigger('focus');
  });

  /* ---------- Remove a row ---------- */
  $(document).on('click', '.as-row-remove', function () {
    var $row = $(this).closest('.as-row');
    var type = $row.closest('.as-repeater').data('type');
    if (window.confirm(L.confirmDel || '确定删除这一项吗？')) {
      $row.remove();
      renumber(type);
    }
  });

  /* ---------- Reorder rows ---------- */
  $(document).on('click', '.as-row-up', function () {
    var $row = $(this).closest('.as-row');
    var $prev = $row.prev('.as-row');
    if ($prev.length) {
      $row.insertBefore($prev);
      renumber($row.closest('.as-repeater').data('type'));
    }
  });

  $(document).on('click', '.as-row-down', function () {
    var $row = $(this).closest('.as-row');
    var $next = $row.next('.as-row');
    if ($next.length) {
      $row.insertAfter($next);
      renumber($row.closest('.as-repeater').data('type'));
    }
  });

  /* ---------- Keep a single "default expanded" checkbox for series ---------- */
  $(document).on('change', '#as-repeater-series input[name*="[active]"]', function () {
    if ($(this).is(':checked')) {
      $('#as-repeater-series input[name*="[active]"]').not(this).prop('checked', false);
    }
  });
})(jQuery);
