<h1>Details des evenements</h1>

<div class="campaign_info_event">
	Nom de campagne: <b><?php echo $DataObject->campaign['campaign_name']; ?></b><br>
	Date de debut de campagne: 	<b><?php echo $DataObject->campaign['start_at']; ?></b>
</div>
  <table id="event_table" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
      <tr>
        <th></th> 	
        <th>Campaign ID</th>
        <th>Cal Event ID</th>
        <th>Nom du dealer</th>
        <th>Date creation</th>
        <th>Date modificiation</th>
        <th>Date debut d'evenement</th>
        <th>Date fin d'evenement</th>
        <th>Envois</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if(count($DataObject->events) !=0){
        foreach ($DataObject->events as $event) {
        ?>

        <tr>
          <td></td>
          <td><?php echo $event['sender_campaign_id'] ?></td>
          <td><?php echo $event['cal_event_id']; ?></td>
          <td><?php echo $event['dealer_storename']; ?></td>
          <td><?php echo $event['created_at']; ?></td>
          <td><?php echo $event['updated_at']; ?></td>
          <td><?php echo date('Y-m-d', strtotime($event['cal_datestart'])); ?></td>
          <td><?php echo date('Y-m-d', strtotime($event['cal_dateend'])); ?></td>
          <td><?php echo $event['total']; ?></td>
        </tr>
        <?php
         }
       }
      ?>
    </tbody>
  </table>