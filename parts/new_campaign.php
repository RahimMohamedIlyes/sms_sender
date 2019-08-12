<h1 class="text-center">Nouvelle campagne SMS</h1>
<form id="new_campaign_form" method="POST" >
    <div id="validation_message">

    </div>
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="form-group cal_event_id_formGroup">
                <label for="cal_event_id">
                    Dealer
                </label>

                <div id="inputID" style="font-family: Times New Roman">
                    <select id="mySelect" class="selectpicker form-control" onchange="loadPossibleDateEvent(); setFormModified()"
                            onclick="getDealerStoreName()" data-live-search="true"
                            title="Veuillez choisir un concessionnaire">
                    </select>
                </div>

            </div>

            <div class="form-group" style="font-family: Times New Roman">
                <label for="exampleFormControlSelect2">Date des événements</label>
                <select  class="selectpicker form-control" onchange="setFormModified()" multiple id="date_events" title="Veuillez des dates d'événements">

                </select>
                <button type="button" class="mt-2 btn btn-labeled btn-success ajouterBtn" onclick="addCaleventInput()">
                    <span class="btn-label"><i class="fas fa-plus"></i></span>Ajouter
                </button>

            </div>
            <div class="form-group" style="font-family: Times New Roman"> 
                <label for="name">
                    Nom de la campagne
                </label>
                <input type="text" onchange="setFormModified()" name="campaign_name" class="form-control" id="name"/>
            </div>

            <div class="form-group" style="font-family: Times New Roman">
                <label for="message" >
                    Message
                </label>
                <textarea rows="4" class="form-control" onchange="setFormModified()" name="campaign_message" id="message"></textarea>
            </div>

            <div class="form-group">
                <div class="row">

                    <div class="custom-control custom-radio custom-control-inline ">
                        <input type="radio" id="RadioInlineSendNow" checked="true" onchange="disableDatePicker()"
                               name="customRadioInline1" class="custom-control-input">
                        <label class="custom-control-label" for="RadioInlineSendNow">Envoyer maintenant</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="customRadioInline2" name="customRadioInline1"
                               onchange="enabledDatePicker()"
                               class="custom-control-input">
                        <label class="custom-control-label" for="customRadioInline2">Planifier un envoi</label>
                    </div>

                </div>
                <input autocomplete="off" disabled onchange="setFormModified()" class="form-control" name="campaign_launch_date"
                       id="datetimepicker">
            </div>

            <button type="submit" onclick="goToTop() "id="send_new_campaign" class="btn btn-primary" value="Envoyer">
                Envoyer
            </button>
            <button type="reset" value="Reset" class="btn btn-primary" onclick="ResetForm()">
                Réinitialiser
            </button>
        </div>
        <div class="col-md-6">
            <br>
            <div class="row">
                <div class="dual-list list-left col-md-12">
                    <div class="well text-right" style="font-family: Times New Roman">
                        <div class="row">
                            <div class="input-group col-md-9">
                                <input class="form-control py-2 border-right-0 border" type="search"
                                       placeholder="Chercher"
                                       id="example-search-input" name="SearchDualList">
                                <span class="input-group-append">
                                <button class="btn btn-outline-secondary border-left-0 border" type="button">
                                <i class="fa fa-search"></i>
                                </button>
                                </span>
                            </div>
                            <div class="col-md-3">
                                <div class="btn-group">
                                    <a class="btn btn-default selector" title="select all">Choisir tous<i
                                                class="pl-2 glyphicon glyphicon-unchecked"></i></a>
                                </div>
                            </div>
                        </div>
                        <ul class="list-group" id="list_cal_event" name="cal_event_id">

                        </ul>
                        <button type="button" class="mt-2 btn btn-labeled btn-danger float-left"
                                onclick="deleteCalEventInput()">
                            <span class="btn-label"><i class="glyphicon glyphicon-remove"></i></span>Annuler
                        </button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered" id="tags_table">
                <thead> 
                <tr>
                    <th>Tags</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tags as $tag) { ?>

                    <tr>
                        <td class="tag"><?php echo $tag['tag']; ?></td>
                        <td><?php echo $tag['description']; ?></td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>
            

</form>
</div>
</div>




