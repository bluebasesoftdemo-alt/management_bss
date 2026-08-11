<?php
require '../../../connect.php';
include("../../../user.php");
$userrole = $_SESSION['userrole'];
$candidateid = $_SESSION['candidateid'];

$staff = $con->query("select * from staff_master where candid_id='$candidateid'");
$sfet = $staff->fetch();
$staff_id = $sfet['id'];
?>

<head>
  <link rel="stylesheet" href="Qvision\commonstyle.css">
</head>

<style>
  .card-primary:not(.card-outline)>.card-header{
		background-color: #f1cc61 !important;
	}
  /* #page-wrapper{
	margin-left: 117px !important;
}
.btn-warning{
	padding-top: 0px !important;
}

.btn-warning{
	background-color: #337ab7 !important;
    border-color: #337ab7 !important;
}
.btn-success{
	background-color: #5cb85c !important;
    border-color: #5cb85c !important;
}
.page-header{
	border-bottom: 3px solid #eee !important;
} */
</style>
<div class="card card-primary">
  <div class="card-header">
    <h3 class="card-title">
      <font size="5"> Staff Asset List </font>
    </h3>

  </div>


        <div class="card-body">
          <table class="table table-striped table-bordered table-hover display nowrap" id="example1" style="width:100%">
            <thead>
              <th>ID</th>
              <th>Employee Name</th>
              <th>Access</th>
              <th>Status</th>
              <th>Action</th>
              <!--th>Tools</th-->
            </thead>
            <tbody>
              <?php
              $emp_sql = $con->query("SELECT sm.emp_name,a.asset_master_id,a.id as sid,a.status as status FROM staff_access_request a join staff_master sm on a.staff_id=sm.id where a.status!=1");

              //echo "SELECT sm.emp_name,s.stationaries,s.system_or_laptop,s.id_card,s.cug,s.access_card,s.erp_access,s.mail_id,s.id AS sid FROM staff_asset s join staff_master sm on s.emp_name=sm.id";
              $i = 1;
              while ($emp_res = $emp_sql->fetch(PDO::FETCH_ASSOC)) {
              ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $emp_res['emp_name']; ?></td>
                  <td><?php
                      $aids = $emp_res['asset_master_id'];
                      $ass = $con->query("select * from assets_master where id in ('$aids')");
                      while ($afet = $ass->fetch()) {
                        $dat = $afet['name'];
                        echo $dat . ",";
                      }
                      ?></td>
                  <td>
                        <?php
                        switch ($emp_res['status']) {
                            case 0:
                                echo "Requested";
                                break;
                            case 1:
                                echo "Pending";
                                break;
                            case 2:
                                echo "Allocated";
                                break;
                            case 3:
                                echo "Accepted";
                                break;
                            case 4:
                                echo "Approved";
                                break;
                            default:
                                echo "Unknown";
                        }
                        ?>
                    </td>
                  <td>
                      <?php
                      if ($emp_res['status'] == 0) {
                      ?>
                          <button class="btn btn-primary btn-sm"
                              onclick="staff_asset_approve_page(<?php echo $emp_res['sid']; ?>)">
                              Approve
                          </button>
                      <?php
                      } elseif ($emp_res['status'] == 4) {
                      ?>
                          <button class="btn btn-success btn-sm"
                              onclick="staff_asset_view(<?php echo $emp_res['sid']; ?>)">
                              View
                          </button>
                      <?php
                      } else {
                          echo "-";
                      }
                      ?>
                    </td>
                </tr>
              <?php
                $i++;
              }
              ?>
            </tbody>
          </table>

        </div>
      

<script>
  $(document).ready(function() {
    $('.dataTables-example').DataTable({
      responsive: true
    });
  });
</script>
<script>
  function staff_asset_view(v) {
    $.ajax({
      type: "POST",
      url: "qvision/Recruitment/staff_asset/staff_asset_view.php?id=" + v,
      success: function(data) {
        $("#main_content").html(data);
      }
    })
  }

  function staff_asset_approve_page(v) {
    $.ajax({
      type: "POST",
      url: "qvision/Recruitment/staff_asset/staff_asset_approve.php?id=" + v,
      success: function(data) {
        $("#main_content").html(data);
      }
    })
  }
</script>