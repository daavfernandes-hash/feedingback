(function ($) {
  "use strict";

  var cfg = window.feedingbackFooterAdmin || {};
  var $form = $("#feedingback-footer-form");
  var $notice = $("#feedingback-footer-notice");
  var $submitBtn = $form.find("#feedingback-footer-submit, #submit, input[type=submit]").first();

  if (!$form.length) {
    return;
  }

  var saveLabel = cfg.saveLabel || "Save Footer Content";
  var savedLabel = cfg.savedLabel || "Saved";
  var savingLabel = cfg.savingLabel || "Saving…";
  var pages = cfg.pages || [];

  function markFooterSaved() {
    if ($submitBtn.length) {
      $submitBtn.val(savedLabel);
    }
  }

  function markFooterDirty() {
    if ($submitBtn.length && $submitBtn.val() === savedLabel) {
      $submitBtn.val(saveLabel);
    }
  }

  function reindexLinks() {
    $("#footer-links-container .fb-link-row").each(function (i) {
      var $row = $(this);
      $row.attr("data-index", i);
      $row.find('[name^="footer_nav_links["]').each(function () {
        var name = $(this).attr("name");
        if (name) {
          $(this).attr("name", name.replace(/\[\d+\]/, "[" + i + "]"));
        }
      });
    });
  }

  function appendPressKitRow(id, filename, thumbUrl) {
    var html =
      '<div class="fb-press-kit-row">' +
      '<span class="fb-drag-handle" title="' +
      (cfg.i18n && cfg.i18n.dragReorder ? cfg.i18n.dragReorder : "Drag to reorder") +
      '">☰</span>' +
      '<img src="' +
      thumbUrl +
      '" alt="" class="fb-press-kit-thumb">' +
      '<span class="fb-file-name">' +
      $("<div>").text(filename).html() +
      "</span>" +
      '<input type="hidden" name="press_kit_images[]" value="' +
      id +
      '">' +
      '<button type="button" class="button-link fb-remove-press-kit-image">' +
      (cfg.i18n && cfg.i18n.remove ? cfg.i18n.remove : "Remove") +
      "</button>" +
      "</div>";
    $("#press-kit-images-container").append(html);
    markFooterDirty();
  }

  function prepareFooterFormForSubmit() {
    reindexLinks();

    if ($("#press-kit-images-container .fb-press-kit-row").length === 0) {
      $form.find('input[name="press_kit_images_clear"]').remove();
      $('<input type="hidden" name="press_kit_images_clear" value="1">').appendTo($form);
    } else {
      $form.find('input[name="press_kit_images_clear"]').remove();
    }
  }

  if (cfg.justSaved) {
    markFooterSaved();
  }

  if ($.fn.sortable) {
    $("#footer-links-container").sortable({
      items: ".fb-link-row",
      handle: ".fb-drag-handle",
      axis: "y",
      update: function () {
        reindexLinks();
        markFooterDirty();
      },
    });
    $("#press-kit-images-container").sortable({
      items: ".fb-press-kit-row",
      handle: ".fb-drag-handle",
      axis: "y",
      update: markFooterDirty,
    });
  }

  $("#add-press-kit-image").on("click", function (e) {
    e.preventDefault();
    if (typeof wp === "undefined" || !wp.media) {
      return;
    }
    var frame = wp.media({
      title: (cfg.i18n && cfg.i18n.addPressKitImage) || "Add press kit image",
      button: {
        text: (cfg.i18n && cfg.i18n.addToPressKit) || "Add to press kit",
      },
      multiple: true,
      library: { type: "image" },
    });
    frame.on("select", function () {
      frame.state().get("selection").each(function (attachment) {
        var a = attachment.toJSON();
        var thumb =
          a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url;
        appendPressKitRow(a.id, a.filename || a.title || "", thumb);
      });
    });
    frame.open();
  });

  $(document).on("click", ".fb-remove-press-kit-image", function () {
    $(this).closest(".fb-press-kit-row").remove();
    markFooterDirty();
  });

  $(document).on("change", ".fb-link-type", function () {
    var $row = $(this).closest(".fb-link-row");
    var external = $(this).val() === "external";
    $row.find(".fb-link-page").toggle(!external);
    var $url = $row.find(".fb-link-url");
    $url.toggle(external);
    if (!external) {
      $url.prop("required", false);
    }
  });

  $(document).on("click", ".fb-remove-link", function () {
    $(this).closest(".fb-link-row").remove();
    reindexLinks();
    markFooterDirty();
  });

  $("#add-footer-link").on("click", function () {
    var i = $("#footer-links-container .fb-link-row").length;
    var pageOptions =
      '<option value="">' +
      ((cfg.i18n && cfg.i18n.selectPage) || "— Select page —") +
      "</option>";
    pages.forEach(function (p) {
      pageOptions +=
        '<option value="' +
        p.id +
        '">' +
        $("<div>").text(p.title).html() +
        "</option>";
    });
    var html =
      '<div class="fb-link-row" data-index="' +
      i +
      '">' +
      '<span class="fb-drag-handle">☰</span>' +
      '<input type="text" name="footer_nav_links[' +
      i +
      '][label]" class="regular-text fb-link-label" placeholder="' +
      ((cfg.i18n && cfg.i18n.label) || "Label") +
      '">' +
      '<select name="footer_nav_links[' +
      i +
      '][type]" class="fb-link-type">' +
      '<option value="internal">' +
      ((cfg.i18n && cfg.i18n.internalPage) || "Internal page") +
      "</option>" +
      '<option value="external">' +
      ((cfg.i18n && cfg.i18n.externalUrl) || "External URL") +
      "</option>" +
      "</select>" +
      '<select name="footer_nav_links[' +
      i +
      '][page_id]" class="fb-link-page">' +
      pageOptions +
      "</select>" +
      '<input type="text" name="footer_nav_links[' +
      i +
      '][url]" class="regular-text fb-link-url" placeholder="https://" style="display:none;">' +
      '<button type="button" class="button-link fb-remove-link">' +
      ((cfg.i18n && cfg.i18n.remove) || "Remove") +
      "</button>" +
      "</div>";
    $("#footer-links-container").append(html);
    markFooterDirty();
  });

  var mediaFrames = {};
  $(document).on("click", ".fb-media-upload", function (e) {
    e.preventDefault();
    if (typeof wp === "undefined" || !wp.media) {
      return;
    }
    var target = $(this).data("target");
    var $filenameSpan = $("#" + $(this).data("filename"));
    if (mediaFrames[target]) {
      mediaFrames[target].open();
      return;
    }
    mediaFrames[target] = wp.media({
      title: (cfg.i18n && cfg.i18n.selectFile) || "Select file",
      button: { text: (cfg.i18n && cfg.i18n.useFile) || "Use this file" },
      multiple: false,
      library: { type: "" },
    });
    mediaFrames[target].on("select", function () {
      var attachment = mediaFrames[target]
        .state()
        .get("selection")
        .first()
        .toJSON();
      $("#" + target).val(attachment.id);
      $filenameSpan.text(attachment.filename || attachment.title || "");
      markFooterDirty();
    });
    mediaFrames[target].open();
  });

  $(document).on("click", ".fb-media-clear", function (e) {
    e.preventDefault();
    $("#" + $(this).data("target")).val("");
    $("#" + $(this).data("filename")).text("");
    markFooterDirty();
  });

  $form.on(
    "input change",
    ":input:not(#feedingback-footer-submit)",
    markFooterDirty
  );

  $form.on("submit", function () {
    prepareFooterFormForSubmit();
    if ($submitBtn.length) {
      $submitBtn.val(savingLabel);
    }
  });
})(jQuery);
