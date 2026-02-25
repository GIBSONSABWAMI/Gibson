<?php include 'db_connect.php' ?>

<?php
if(isset($_GET['id'])){
$booking = $conn->query("SELECT * from audience where id = ".$_GET['id']);
foreach($booking->fetch_array() as $k => $v){
    $$k = $v;
}
}
?>
<div class="container-fluid">
    <form action="" id="manage-register">
        <input type="hidden" name="id" value="<?php echo isset($id) ? $id :'' ?>">
        <div class="form-group">
            <label for="" class="control-label">Event</label>
            <select name="event_id" id="" class="custom-select select2">
                <option></option>
                <?php 
                $event = $conn->query("SELECT * FROM events order by event asc");
                while($row=$event->fetch_assoc()):
                ?>
                <option value="<?php echo $row['id'] ?>" <?php echo isset($event_id) && $event_id == $row['id'] ? 'selected' : '' ?>><?php echo ucwords($row['event']) ?></option>
            <?php endwhile; ?>
            </select>
        </div>
       <div class="form-group">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="1" id="payment_status" name="payment_status" <?php echo isset($payment_status) && $payment_status == 1 ? "checked" : '' ?>>
              <label class="form-check-label" for="payment_status">
                verified
              </label>
            </div>
        </div>
        <div class="form-group">
    <label for="" class="control-label">Status</label>
    <select name="status" id="status" class="custom-select">
        <option value="0" <?php echo isset($status) && $status == 0 ? "selected" : '' ?>>For Verification</option>
        <option value="1" <?php echo isset($status) && $status == 1 ? "selected" : '' ?>>Confirmed</option>
        <option value="2" <?php echo isset($status) && $status == 2 ? "selected" : '' ?>>Cancelled</option>
    </select>
</div>

<!-- Hidden by default -->
<div class="form-group" id="cancel-reason-box" style="display:none;">
    <label for="cancel_reason" class="control-label">Reason for Cancellation</label>
    <textarea name="cancel_reason" id="cancel_reason" class="form-control" placeholder="Enter reason..."></textarea>
</div>

<script>
document.getElementById('status').addEventListener('change', function () {
    let reasonBox = document.getElementById('cancel-reason-box');

    if (this.value == "2") {
        reasonBox.style.display = "block";   // show when Cancelled
    } else {
        reasonBox.style.display = "none";    // hide otherwise
    }
});

// If editing an existing record where status is already "Cancelled"
window.addEventListener('load', function () {
    let status = document.getElementById('status').value;
    if (status == "2") {
        document.getElementById('cancel-reason-box').style.display = "block";
    }
});
</script>
    </form>
</div>

<script>
    $('#manage-register').submit(function(e){
        e.preventDefault()
        start_load()
        $.ajax({
            url:'ajax.php?action=save_register',
            method:"POST",
            data:$(this).serialize(),
            success:function(resp){
                if(resp == 1){
                    alert_toast("Audience Registration successfully updated","success")
                    setTimeout(function(){
                        location.reload()
                    },1500)
                }
            }
        })
    })
</script>