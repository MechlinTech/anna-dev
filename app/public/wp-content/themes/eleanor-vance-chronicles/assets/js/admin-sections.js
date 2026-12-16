/**
 * Page Sections admin: add, reorder, duplicate, delete and media pickers.
 */
(function ($) {
  'use strict';

  var cfg = window.evSectionsAdmin || {};
  var $form = $('#ev-sections-form');
  var $list = $('#ev-sections-list');

  if (!$list.length) {
    return;
  }

  var dirty = false;

  function markDirty() {
    dirty = true;
  }

  // Keep input names sequential (option[0][field], option[1][field], ...) in display order.
  function reindex() {
    $list.children('.ev-card').each(function (position) {
      $(this)
        .find('[name]')
        .each(function () {
          this.name = this.name.replace(/^([A-Za-z0-9_]+)\[[^\]]*\]/, '$1[' + position + ']');
        });
    });
    $('#ev-empty').prop('hidden', $list.children('.ev-card').length > 0);
  }

  function setOpen($card, open) {
    $card.find('.ev-card__body').prop('hidden', !open);
    $card.find('.ev-card__toggle').attr('aria-expanded', open ? 'true' : 'false');
  }

  function describeAddType() {
    var $opt = $('#ev-add-type option:selected');
    $('#ev-add-desc').text($opt.data('desc') || '');
  }

  $list.sortable({
    handle: '.ev-card__handle',
    items: '> .ev-card',
    placeholder: 'ev-card ev-card--placeholder',
    forcePlaceholderSize: true,
    tolerance: 'pointer',
    update: function () {
      reindex();
      markDirty();
    }
  });

  $list.on('click', '.ev-card__toggle', function () {
    var $card = $(this).closest('.ev-card');
    setOpen($card, $card.find('.ev-card__body').prop('hidden'));
  });

  $list.on('click', '.ev-up', function () {
    var $card = $(this).closest('.ev-card');
    $card.prev('.ev-card').before($card);
    reindex();
    markDirty();
  });

  $list.on('click', '.ev-down', function () {
    var $card = $(this).closest('.ev-card');
    $card.next('.ev-card').after($card);
    reindex();
    markDirty();
  });

  $list.on('click', '.ev-del', function () {
    if (window.confirm(cfg.confirmDelete || 'Delete this section?')) {
      $(this).closest('.ev-card').remove();
      reindex();
      markDirty();
    }
  });

  $list.on('click', '.ev-dup', function () {
    var $card = $(this).closest('.ev-card');
    var $clone = $card.clone();

    // Cloning does not copy typed values of textareas and selects.
    $card.find('textarea').each(function (i) {
      $clone.find('textarea').eq(i).val($(this).val());
    });
    $card.find('select').each(function (i) {
      $clone.find('select').eq(i).val($(this).val());
    });

    // A copy gets its own identity and anchor.
    $clone.find('input[name$="[uid]"]').val('');
    $clone.find('input[name$="[anchor]"]').val('');
    $clone.removeClass('ui-sortable-helper');
    $card.after($clone);
    reindex();
    setOpen($clone, true);
    markDirty();
  });

  $list.on('change', '.ev-card__vis input[type="checkbox"]', function () {
    $(this).closest('.ev-card').toggleClass('is-off', !this.checked);
  });

  $list.on('input', '[data-ev-summary]', function () {
    var text = $.trim($(this).val()) || cfg.untitled || '';
    $(this).closest('.ev-card').find('.ev-card__summary').text(text);
  });

  // Media Library pickers (images and video).
  $list.on('click', '.ev-media__choose', function (event) {
    event.preventDefault();
    var $wrap = $(this).closest('.ev-media');
    var kind = $wrap.data('kind') === 'video' ? 'video' : 'image';

    var frame = wp.media({
      title: kind === 'video' ? cfg.chooseVideo : cfg.chooseImage,
      button: { text: cfg.useMedia },
      library: { type: kind },
      multiple: false
    });

    frame.on('select', function () {
      var file = frame.state().get('selection').first().toJSON();
      var $preview = $wrap.find('.ev-media__preview').empty();

      $wrap.find('.ev-media__url').val(file.url);
      $wrap.find('.ev-media__id').val(file.id);

      if (kind === 'image') {
        var thumb = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
        $('<img>', { src: thumb, alt: '' }).appendTo($preview);
      } else {
        $('<span>', { 'class': 'ev-media__file', text: file.filename || file.url }).appendTo($preview);
      }
      markDirty();
    });

    frame.open();
  });

  $list.on('click', '.ev-media__remove', function (event) {
    event.preventDefault();
    var $wrap = $(this).closest('.ev-media');
    $wrap.find('.ev-media__url').val('');
    $wrap.find('.ev-media__id').val('0');
    $wrap.find('.ev-media__preview').text($wrap.data('kind') === 'video' ? cfg.noVideo : cfg.noImage);
    markDirty();
  });

  // Add a new section from the matching <template>.
  $('#ev-add-section').on('click', function () {
    var type = $('#ev-add-type').val();
    var tpl = document.getElementById('ev-tpl-' + type);
    if (!tpl) {
      return;
    }

    var html = tpl.innerHTML.replace(/__INDEX__/g, 'new' + Date.now());
    var $card = $($.parseHTML($.trim(html))).filter('.ev-card').first();
    $list.append($card);
    reindex();
    setOpen($card, true);
    markDirty();

    $('html, body').animate({ scrollTop: $card.offset().top - 60 }, 250);
    $card.find('input[type="text"], textarea').first().trigger('focus');
  });

  $('#ev-add-type').on('change', describeAddType);
  describeAddType();

  $('#ev-expand-all').on('click', function () {
    $list.children('.ev-card').each(function () {
      setOpen($(this), true);
    });
  });

  $('#ev-collapse-all').on('click', function () {
    $list.children('.ev-card').each(function () {
      setOpen($(this), false);
    });
  });

  $form.on('change input', 'input, textarea, select', markDirty);
  $form.on('submit', function () {
    reindex();
    dirty = false;
  });

  window.addEventListener('beforeunload', function (event) {
    if (dirty) {
      event.preventDefault();
      event.returnValue = cfg.leave || '';
    }
  });

  reindex();
})(jQuery);
