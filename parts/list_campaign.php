<p><h1>Liste des campagnes SMS</h1></p>

<p><a href="?f=new_campaign" class="btn btn-primary float-right">Nouvelle campagne</a></p>
<p>
	<h2>Filtres</h2>
  	<div class="form-check">
  		<input class="form-check-input" type="checkbox"  id="hide_deleted" onchange="toggle_hide_deleted(this)" checked>
  		<label class="form-check-label" for="hide_deleted">
    		Cacher les campagnes supprimees
  		</label>
	</div>

	<div class="form-check">
  		<input class="form-check-input" type="checkbox"  id="hide_past" onchange="toggle_hide_past(this)" checked>
  		<label class="form-check-label" for="hide_past">
    		Cacher campagnes passees
  		</label>
	</div>

 <table id="example" class="display nowrap" style="visibility: hidden;">
    <thead>
    <tr>
        <th class="all"></th>
        <th>Nom de la campagne</th>
        <th>Événement</th>        
        <th>Message</th>
        <th>Envois</th>
        <th>Début de la campagne</th>
        <th class="none">Message complet</th>
        <th class="none"></th>
    </tr>
    </thead>
    <tbody>
      <?php
      if(count($DataObject->campaigns) !=0){
        foreach ($DataObject->campaigns as $campaign) {
        ?>

        <tr class="<?php if ($campaign['is_deleted']){ echo 'deleted'; }
                         else if ($campaign['is_past']){ echo ' past'; } ?>">
          <td class="all"></td>
          <td><?php echo $campaign['campaign_name']; ?></td>
          <td><?php echo $campaign['cal_event_ids']; ?></td>          
          <td><?php echo $campaign['message_short']; ?></td>
          <td><?php echo $campaign['total']; ?></td>
          <td><?php echo $campaign['start_at']; ?></td>
          <td class="none"><?php echo $campaign['message']; ?></td>
          <td class="none">
            <?php 
            if (!$campaign['is_deleted'] and !$campaign['is_past']){ 
                echo '<a class="btn btn-success" href="?f=edit_campaign&campaign_id=' . $campaign['sender_campaign_id'] . '">Modifier</a> ';
            }
            echo '<a class="btn btn-info" href="?f=duplicate_campaign&campaign_id=' . $campaign['sender_campaign_id'] . '">Dupliquer</a> 
                    <a class="btn btn-warning" href="?f=event_details&campaign_id=' . $campaign['sender_campaign_id'] . '">Voir Détails</a> ';
             ?></td>

        </tr>
        <?php
         }
       }
      ?>
    </tbody>
</table>
<br>
