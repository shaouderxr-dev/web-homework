// Implemented by: CHOUDER ACHREF ABDELDJALIL (worked alone, could not find partners)
// TD3 - Exercise 7: save the attendance with AJAX, without reloading the page
$(document).ready(function () {

    // A student who participated is necessarily present
    $("#attendanceTable").on("change", "input[type=checkbox]", function () {
        var row = $(this).closest("tr");
        if ($(this).hasClass("participated") && this.checked) {
            row.find(".present").prop("checked", true);
        }
        if ($(this).hasClass("present") && !this.checked) {
            row.find(".participated").prop("checked", false);
        }
        $("#saveMessage").text("Unsaved changes").attr("class", "");
    });

    $("#saveBtn").on("click", function () {
        var records = [];
        $("#attendanceTable tbody tr").each(function () {
            records.push({
                id: $(this).data("id"),
                present: $(this).find(".present").is(":checked") ? 1 : 0,
                participated: $(this).find(".participated").is(":checked") ? 1 : 0
            });
        });

        $("#saveBtn").prop("disabled", true);
        $("#saveMessage").text("Saving...").attr("class", "");

        $.ajax({
            url: "save_attendance.php",
            type: "POST",
            data: { records: records },
            dataType: "json",
            success: function (response) {
                $("#saveMessage").text(response.message)
                    .attr("class", response.success ? "success" : "error");
            },
            error: function () {
                $("#saveMessage").text("Could not save. Check your session and try again.")
                    .attr("class", "error");
            },
            complete: function () {
                $("#saveBtn").prop("disabled", false);
            }
        });
    });
});
