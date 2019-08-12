<h1 class="text-center">Dupliquer une  campagne</h1>
<form method="POST" id="duplicate_campaign_form">
    <div id="validation_message">
    </div>
    <div class="row mb-5">
        <div class="col-md-6">
            <input type="hidden" name="sender_campaign_id" value="<?php echo $_GET['campaign_id'] ?>">
            <div class="form-group cal_event_id_formGroup">
                <label for="cal_event_id">
                    Dealer
                </label>

                <div id="inputID">
                    <select id="mySelect" class="selectpicker form-control" onchange="loadPossibleDateEvent(); setFormModified();"
                            onclick="getDealerStoreName()" data-live-search="true"
                            title="Veuillez choisir un concessionnaire">
                    </select>
                </div>

            </div>
            <div class="form-group">
                <label for="exampleFormControlSelect2">Date des événements</label>
                <select  class="selectpicker form-control" multiple id="date_events" onchange="setFormModified()" title="Veuillez des dates d'événements">
                </select>
                <button type="button" class="mt-2 btn btn-labeled btn-success ajouterBtn" onclick="addCaleventInput()">
                    <span class="btn-label"><i class="fas fa-plus"></i></span>Ajouter
                </button>
            </div>
            <div class="form-group">
                <label for="name">
                    Nom de la campagne
                </label>
                <input type="text" name="campaign_name" class="form-control" id="name" onchange="setFormModified()"  value="<?php echo $DataObject->campaign['campaign_name']; ?>"/>
            </div>

            <div class="form-group">
                <label for="message">
                    Message
                </label>
                <textarea rows="4" class="form-control" name="campaign_message" onchange="setFormModified()" id="message"><?php echo $DataObject->campaign['message']; ?></textarea>
            </div>

            <div class="form-group">
                <div class="row">
                    <div class="custom-control custom-radio custom-control-inline ">
                        <input type="radio" id="RadioInlineSendNow"  onchange="disableDatePicker()" name="customRadioInline1" class="custom-control-input">
                        <label class="custom-control-label" for="RadioInlineSendNow">Envoyer maintenant</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="customRadioInline2" checked="true" name="customRadioInline1" onchange="enabledDatePicker()"
                               class="custom-control-input">
                        <label class="custom-control-label" for="customRadioInline2">Planifier un envoi</label>
                    </div>
                </div>
                <input  autocomplete="off" class="form-control" onchange="setFormModified()" name="campaign_launch_date" id="datetimepicker"  value="<?php echo date('Y/m/d H:i', strtotime($DataObject->campaign['start_at'])); ?>"/>
            </div>

            <?php if ($DataObject->campaign['is_deleted'] == 0){ ?>
                <button type="submit" class="btn btn-primary" name="submit_duplicate_campaign" onclick="goToTop()" value="#">Envoyer</button>                    

                <a href="?f=event_details&campaign_id=<?php echo $_GET['campaign_id'] ?>" class="btn btn-primary">Voir details evenements</a>

            <?php } else { ?>
                <a href="?f=list_campaign" class="btn btn-primary">
                    Retour a la liste
                </a>
            <?php } ?>






        </div>
        <div class="col-md-6">
            <br>
            <div class="row">
                <div class="dual-list list-left col-md-12">
                    <div class="well text-right">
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
                        <ul class="list-group" id="list_cal_event">
                            <?php for ($i = 0; $i < count($DataObject->campaign['cal_event_id']); $i++) {?>
                                <li class="list-group-item" value="<?php echo$DataObject->campaign['cal_event_id'][$i];?>">
                                    <?php echo $DataObject->campaign['dealer_storename'][$i][0]['dealer_storename']?>
                                    / Date: <?php echo $DataObject->campaign['start_at']?></li>

                            <?php }?>
                        </ul>
                        <button type="button" class="mt-2 btn btn-labeled btn-danger float-left" onclick="deleteCalEventInput()">
                            <span class="btn-label"><i class="glyphicon glyphicon-remove"></i></span>Annuler
                        </button>
                    </div>
                </div>
            </div>
            <table class="table table-bordered" id="tags_table">
                <thead>
                <tr >
                    <th>Étiquettes</th>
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
        </div>
    </div>
</form>

