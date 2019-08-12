/**
 * Will initialize the Datatable of list_campaign and view event
 * base on the column receive by the json.
 */
$(document).ready(function() {

    $('#hide_deleted').prop('checked', true);
    $('#hide_past').prop('checked', true);

    
    $('#example').DataTable( {
        responsive: {
            details: {
                type: 'column'
            }
        },
        columnDefs: [ {
            className: 'control',
            orderable: false,
            targets:   0
        } ],
        paging: false
    } );
    $('#example').css('visibility', 'visible');

    
    $('#event_table').DataTable( {
        responsive: {
            details: {
                type: 'column'
            }
        },
        columnDefs: [ {
            className: 'control',
            orderable: false,
            targets:   0
        } ],
        paging: false
    } );
} );


/**
 * Va chercher le date picker
 */
$('#datetimepicker').datetimepicker({
    step: 30
});

/**
 * Called when the edit form is submitted
 */
$('#edit_campaign_form').on('submit', function (e) {
    var sendNow = $('#RadioInlineSendNow:checked').length;
    submitFormOperation('edit_campaign_form', sendNow);
});

/**
 * Called when the form of new campaign is submitted
 */
$('#new_campaign_form').on('submit', function (e) {
    var sendNow = $('#RadioInlineSendNow:checked').length;
    submitFormOperation('new_campaign_form', sendNow);
});

/**
 * Called when a duplicate campaign form is submitted
 */
$('#duplicate_campaign_form').on('submit', function (e) {
    var sendNow = $('#RadioInlineSendNow:checked').length;
    submitFormOperation('duplicate_campaign_form', sendNow);
});

/**
 *  The method that will do the ajax post to the database and will process
 *  send the data to be processed to process.php
 * @param formName the form name that was submitted
 * @param sendNow status of the radio button send now
 */
function submitFormOperation(formName, sendNow = false) {

    $('#blockErreur').remove();
    var cal_event_id = [];
    //We get the value selected by the user
    $("#list_cal_event li.list-group-item").each(function () {
        cal_event_id.push($(this).attr("value"));
    });

    //Data that will be sent to process.php
    var formData = {
        'ajax': formName,
        'campaign_name': $('input[name=campaign_name]').val(),
        'campaign_message': $('textarea[name=campaign_message]').val(),
        'campaign_launch_date': (sendNow) ? null : $('input[name=campaign_launch_date]').val(),
        'cal_event_id': cal_event_id,
        'sender_campaign_id': $('input[name=sender_campaign_id]').val()
    };
    $.ajax({
        type: 'POST', // define the type of HTTP verb we want to use (POST for our form)
        url: 'process.php', // the url where we want to POST
        data: formData, // our data object
        dataType: 'json',
    }).done(function (data) {
            showErrorInForm(data, formData['sender_campaign_id'])
        });

    // stop the form from submitting the normal way and refreshing the page
    event.preventDefault();
}

/**
 *  Method that will show the error in the new campaign, edit campaign and duplicate campaign
 * @param data the data of the form
 */
function showErrorInForm(data, sender_campaign_id){
    $('#validation_message').append(" <div id='blockErreur'></div>");
    // here we will handle errors and validation messages
    if (!data.success) {
        if (data.errors.date) {
            $('#blockErreur').append(" <div class='alert alert-danger'>" + data.errors.date + "</div>")
        }
        if (data.errors.id) {
            $('#blockErreur').append(" <div class='alert alert-danger'>" + data.errors.id + "</div>")
        }
        if (data.errors.message) {
            $('#blockErreur').append(" <div class='alert alert-danger'>" + data.errors.message + "</div>")
        }
        if (data.errors.nom_campagne) {
            $('#blockErreur').append(" <div class='alert alert-danger'>" + data.errors.nom_campagne + "</div>")
        }
    } else {
        formModified = false
        if (sender_campaign_id != null) {
            window.location.href = '/?f=list_campaign';
        } else {
            $('#blockErreur').append(" <div class='alert alert-success'>" + data.message + "</div>");
           
        }
    }
}


/**
 * Method that will load the possible event for the user to select
 * from the event multiple select input
 */
function loadPossibleDateEvent() {

    var selectBox = document.getElementById("mySelect");
    var selectedValue = selectBox.options[selectBox.selectedIndex].value;

    // We get the cal_event that are already selected by the user to avoid duplicate
    var cal_event_id = [];
    $("#list_cal_event li.list-group-item").each(function () {
        cal_event_id.push($(this).attr("value"));
    });
    //fetch the possible date
    $.ajax({
        "type": "POST",
        "url": "fetch_dealers.php",
        "data": "dealer_id=" + selectedValue,
        "dataType": "json",
        "success": function (data) {
            $('#date_events').empty();

            //We load the value in the multiple select
            for (var i = 0; i < data.length; i++) {
                if (!cal_event_id.includes(data[i]["cal_event_id"])) {
                    $('#date_events').append("<option value='" + data[i]["cal_event_id"] + "'>" +
                    '('+data[i]["cal_event_id"] +') ' + data[i]["cal_datestart"] + " à " + data[i]["cal_dateend"] +"</option>");
                }
            }
            $("#date_events").selectpicker('refresh');

        }
    });
}


/**
 * Method that dd the tag at the cursor position in the text area
 */
$("#tags_table .tag").click(function(){
    var cursorPos = $('#message').prop('selectionStart');
    var v = $('#message').val();
    var textBefore = v.substring(0,  cursorPos );
    var textAfter  = v.substring( cursorPos, v.length );
    $('#message').val( textBefore+ (this).innerHTML +textAfter );
});
/*
*	Demande a l'utilisateur de confirmer sil veut supprimer une campagne
*	Si oui, on fait un call ajax pour effacer la campagne et rediriger
*/
function deleteCampaign(sender_campaign_id) {

    if (confirm("Voulez-vous vraiment supprimer " + sender_campaign_id + "?")) {

        $.ajax({
            url: 'functions.php',
            data: {
                ajax: 'deleteCampaign',
                id: sender_campaign_id
            },
            type: 'post',
            success: function (output) {

                window.location.replace('http://' + location.hostname + '/?f=list_campaign');
            }
        });
    }
}

/**
 * Hide the campaign that got deleted on the page list campaign
 * @param element
 */
function toggle_hide_deleted(element) {

    if (element.checked) {
        $('.deleted').hide();
    }
    else {
        $('.deleted').show();
    }
}

function hide_deleted() {

    $('.deleted').hide();
}

/*
*	cache les anciennes campagnes dans la page list_campaigns
*/
function toggle_hide_past(element) {

    if (element.checked) {
        $('.past').hide();
    }
    else {
        $('.past').show();
    }
}

function getDealerStoreName() {

    $.ajax({
        type: "POST",
        url: 'functions.php',
        data: {
            ajax: "getDealerStoreName",
        },
        dataType: 'json',
        success: function (data) {
            addOptionInDealerSelect(data);
        },

    });
}

/**
 * Function that add option in the select of the dealer
 * @param data the date return from the ajax ressource
 */
function addOptionInDealerSelect(data) {
    for (var i = 0; i < data.length; i++) {
        $("#mySelect").append("<option value='" + data[i]["dealer_id"] + "'>"
            + data[i]["dealer_storename"] +
            ' (' + data[i]["dealer_id"] + ")</option>" +
            "<option data-divider='true'></option>"
        )
    }
    $("#mySelect").selectpicker('refresh');

}

function enabledDatePicker() {
    $('#datetimepicker').prop('disabled', false);
}

function disableDatePicker() {
    $('#datetimepicker').prop('disabled', true);

}

function ResetForm() {
    disableDatePicker();
    $('.list-group-item').remove();
    $("#mySelect option").remove();
    $("#date_events option").remove();
    getDealerStoreName();
}

/**
 * Function that add a callEvent input when the button is clicked
 */
function addCaleventInput() {

    var dealerName = $("#mySelect").find("option:selected").text();
    var date_cal_event = $("#date_events").find("option:selected");
    var cal_events_id = $("#date_events").val();
    for (var i = 0; i < cal_events_id.length; i++) {
        $(".list-group").append("<li class='list-group-item' value='" + cal_events_id[i] + "'>" + dealerName + " /" + " Date: &nbsp" + date_cal_event[i].innerText + "</li>")
    }


    $("#mySelect").val('default').selectpicker('refresh');
    $('#date_events').val('default').selectpicker('deselectAll').empty().selectpicker('refresh');



}

function hide_past() {
    $('.past').hide();
}


/**
 * cache les anciennes campagnes dans la page list_campaigns
 * @param element
 */
function toggle_hide_past(element) {
    if (element.checked) {
        $('.past').hide();
    }
    else {
        $('.past').show();
    }
}

/*****test********/
function deleteCalEventInput() {
    $('.list-group-item.active').remove();
}

/**
 * Method for the item selecter
 */
$(function () {

    $('body').on('click', '.list-group .list-group-item', function () {
        $(this).toggleClass('active');
    });
    $('.dual-list .selector').click(function () {
        var $checkBox = $(this);
        if (!$checkBox.hasClass('selected')) {
            $checkBox.addClass('selected').closest('.well').find('ul li:not(.active)').addClass('active');
            $checkBox.children('i').removeClass('glyphicon-unchecked').addClass('glyphicon-check');
        } else {
            $checkBox.removeClass('selected').closest('.well').find('ul li.active').removeClass('active');
            $checkBox.children('i').removeClass('glyphicon-check').addClass('glyphicon-unchecked');
        }
    });
    // The search algorithm
    $('[name="SearchDualList"]').keyup(function (e) {
        var code = e.keyCode || e.which;
        if (code == '9') return;
        if (code == '27') $(this).val(null);
        var $rows = $(this).closest('.dual-list').find('.list-group li');
        var val = $.trim($(this).val()).replace(/ +/g, ' ').toLowerCase();
        $rows.show().filter(function () {
            var text = $(this).text().replace(/\s+/g, ' ').toLowerCase();
            return !~text.indexOf(val);
        }).hide();
    });

});

$('#mySelect').on('loaded.bs.select', function () {
    getDealerStoreName();

});

function goToTop() {
   $(document).scrollTop(0)
}

var formModified = false;

function setFormModified(){
    formModified = true;
}

window.onbeforeunload = function() {
    if(formModified){
        return "Are you sure you want to leave?"; 
    }
   
}
