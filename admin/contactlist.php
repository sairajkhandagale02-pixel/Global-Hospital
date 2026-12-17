<?php include_once('adminnavbar.php'); ?>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div
          class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Enquery List</h1>
          <span class="text-muted">Enquiries received from the website contact form</span>
        </div>
      <div class="table-responsive">
         <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>Sr No</th>
                  <th>Name</th>
                  <th>Mobile</th>
                  <th>Email</th>
                  <th>Subject</th>
                  <th>Message</th>
                  <th>Date Time</th>
                </tr>
              </thead>
              <tbody>
              <?php
              $i=1;
                $sql="select * from tblcontact order by insert_time desc";
                $res=mysqli_query($conn,$sql);
                if ($res && mysqli_num_rows($res) > 0) {
                  while($row=mysqli_fetch_assoc($res)){ ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['subject']); ?></td>
                  <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                  <td><?php echo date('d-M-Y h:i:s a',strtotime($row['insert_time'])); ?></td>
                 </tr>
              <?php  }
                } else { ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No contact messages yet.</td></tr>
              <?php } ?>
              </tbody>
           </table>
      </div>
      </main>
<?php include_once('adminfooter.php'); ?>
    