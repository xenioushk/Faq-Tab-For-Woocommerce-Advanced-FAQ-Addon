import { isFaqSelectedElsewhere } from "./faq-select-utils"

;(function ($) {
  $(function () {
    var hasUnsavedChanges = false
    var isSubmitting = false

    function markUnsavedChanges() {
      hasUnsavedChanges = true
    }

    function refreshFaqChoices() {
      var selectedFaqIds = {}
      var $faqSelects = $(".bwl_cmb_repeat_field_container .baf-faq-searchable")

      $faqSelects.each(function () {
        var faqId = String($(this).val() || "")

        if (faqId) {
          selectedFaqIds[faqId] = (selectedFaqIds[faqId] || 0) + 1
        }
      })

      $faqSelects.each(function () {
        var currentFaqId = String($(this).val() || "")

        $(this)
          .find("option")
          .each(function () {
            var faqId = String($(this).val() || "")
            var selectedInAnotherRow = faqId && selectedFaqIds[faqId] > (faqId === currentFaqId ? 1 : 0)

            $(this).prop("disabled", Boolean(selectedInAnotherRow))
          })
      })
    }

    function initializeSearchableFaqSelect($select) {
      if (typeof $select.selectWoo === "function" && !$select.hasClass("enhanced")) {
        $select.selectWoo({
          minimumResultsForSearch: 0,
          width: "100%",
        })
        $select.addClass("enhanced")
      }
    }

    function getDuplicateMessage() {
      return $("#add_new_row").data("duplicateMessage") || "This FAQ is already selected."
    }

    $(".bwl_cmb_remove_file").on("click", function () {
      $("#" + $(this).data("parent_field")).attr("value", "")
    })

    function bwl_cmb_generate_repeat_field($field_type, $field_name, $count_val, $label_text, $delete_text, $upload_text, $default_value) {
      var $repeat_row = ""

      if ($field_type == "repeatable_select") {
        var $select_options = ""

        var $parse_default_value = $.parseJSON($default_value)

        $.each($parse_default_value, function (index, element) {
          $select_options += '<option value="' + index + '">' + element + "</option>"
        })

        $repeat_row += '<li class="bwl_cmb_repeat_row" data-row_count="' + $count_val + '">' + '<select class="baf-faq-searchable" id="' + $field_name + "_" + $count_val + '_url" name="' + $field_name + "[" + $count_val + ']">' + '<option value="" selected="selected">- Select -</option>' + $select_options + "</select>" + '<a class="delete_row" title="' + $delete_text + '" aria-label="' + $delete_text + '">&times;</a>' + "</li>"
      } else {
        $repeat_row += '<li class="bwl_cmb_repeat_row" data-row_count="' + $count_val + '">' + '<span class="label">' + $label_text + "</span> " + '<input id="' + $field_name + "_" + $count_val + '_url" name="' + $field_name + "[" + $count_val + ']" type="text" class="img-path" value="" />' + '<input id="upload_' + $field_name + "_" + $count_val + '_button" type="button" class="button bwl_cmb_upload_file" value="' + $upload_text + '" data-parent_field="' + $field_name + '" data-row_count="' + $count_val + '"/>' + '<div class="clear"></div>' + '<a class="delete_row" title="' + $delete_text + '">' + $delete_text + "</a>" + "</li>"
      }

      return $repeat_row
    }

    // Clone Rows.

    function bkb_get_new_row_id() {
      var new_row_id = 0
      var $bwl_cmb_repeat_field_container = $(".bwl_cmb_repeat_field_container")
      $bwl_cmb_repeat_field_container.find("li").each(function () {
        if ($(this).data("row_count") > new_row_id) {
          new_row_id = $(this).data("row_count")
        }
      })

      return new_row_id
    }

    $("#add_new_row").click(function () {
      var $bwl_cmb_repeat_field_container = $(this).prev(".bwl_cmb_repeat_field_container")
      var $count_val = $bwl_cmb_repeat_field_container.find("li").length

      if ($count_val != 0) {
        $count_val = bkb_get_new_row_id() + parseInt(1)
      }

      var $field_type = $(this).data("field_type")
      var $field_name = $(this).data("field_name")
      var $label_text = $(this).data("label_text")
      var $delete_text = $(this).data("delete_text")
      var $upload_text = $(this).data("upload_text")
      var $default_value = $("#bwl_cmb_data_set").val()

      var $bwl_cmb_new_row_html = bwl_cmb_generate_repeat_field($field_type, $field_name, $count_val, $label_text, $delete_text, $upload_text, $default_value)

      if ($bwl_cmb_repeat_field_container.find("li").length == 0) {
        $bwl_cmb_repeat_field_container.html($bwl_cmb_new_row_html)
      } else {
        $bwl_cmb_repeat_field_container.find("li:last-child").after($bwl_cmb_new_row_html)
      }

      var $newFaqSelect = $bwl_cmb_repeat_field_container.find(".baf-faq-searchable").last()
      initializeSearchableFaqSelect($newFaqSelect)
      refreshFaqChoices()
      markUnsavedChanges()
    })

    // Remove Rows.

    $(document).on("click", ".delete_row", function () {
      var confirmMessage = $("#add_new_row").data("confirmDelete")

      if (!window.confirm(confirmMessage)) {
        return false
      }

      markUnsavedChanges()

      $(this)
        .parent()
        .addClass("bwl_cmb_row_deleted")
        .fadeOut(500, function () {
          $(this).remove()
          refreshFaqChoices()
        })
    })

    // Sortable lists.

    $(".bwl_cmb_repeat_field_container").on("select2:selecting", ".baf-faq-searchable", function (event) {
      var selectedFaqId = String(event.params.args.data.id || "")
      var selectedFaqIds = $(".bwl_cmb_repeat_field_container .baf-faq-searchable")
        .not(this)
        .filter(function () {
          return String($(this).val() || "") === selectedFaqId
        })

      if (selectedFaqId && isFaqSelectedElsewhere(selectedFaqIds.map(function () {
        return String($(this).val() || "")
      }).get(), selectedFaqId)) {
        event.preventDefault()
        window.alert(getDuplicateMessage())
      }
    })

    $(".bwl_cmb_repeat_field_container").on("change", ".baf-faq-searchable", function () {
      markUnsavedChanges()
      refreshFaqChoices()
    })
    $("#baf_woo_tab_hide_status").on("change", markUnsavedChanges)

    $(".bwl_cmb_repeat_field_container .baf-faq-searchable").each(function () {
      initializeSearchableFaqSelect($(this))
    })
    refreshFaqChoices()

    $(".bwl_cmb_repeat_field_container").sortable({
      placeholder: "bwl-cmb-sort-highlight",
      update: markUnsavedChanges,
    })

    $("#post").on("submit", function () {
      isSubmitting = true
    })

    window.addEventListener("beforeunload", function (event) {
      if (hasUnsavedChanges && !isSubmitting) {
        event.preventDefault()
        event.returnValue = ""
      }
    })
  })
})(jQuery)
