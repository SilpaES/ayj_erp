<?php
// chart/index.php
session_start();
include('../config/database_connection.php');

$query = "SELECT id, from_date, to_date FROM fin_yr ORDER BY id DESC";
$statement = $connect->prepare($query);
$statement->execute();
$result = $statement->fetchAll();

$query1 = "SELECT gid, gcap FROM genopt WHERE glist='emonth'";
$statement1 = $connect->prepare($query1);
$statement1->execute();
$result1 = $statement1->fetchAll();
?>

<style>
.erp-dashboard-chart{width:100%;box-sizing:border-box;font-family:"Segoe UI",Arial,sans-serif}
.erp-chart-toolbar{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:14px 18px;background:#fff;border:1px solid #dfe7f2;border-radius:12px 12px 0 0;box-shadow:0 2px 8px rgba(25,65,110,.05)}
.erp-chart-filters{display:flex;align-items:center;flex-wrap:wrap;gap:14px}
.erp-radio{display:inline-flex;align-items:center;gap:7px;color:#173f78;font-size:14px;font-weight:600;cursor:pointer;margin:0}
.erp-radio input{width:16px;height:16px;margin:0;accent-color:#1677d2}
.erp-year-wrap{min-width:260px}
.erp-year-wrap select,.erp-month-wrap select,.erp-date-wrap input{width:100%;height:42px;border:1px solid #cbd9ea;border-radius:8px;background:#fff;color:#173f78;font-size:14px;font-weight:600;padding:0 12px;outline:none;transition:all .2s ease;box-shadow:none}
.erp-year-wrap select:focus,.erp-month-wrap select:focus,.erp-date-wrap input:focus{border-color:#2588e5;box-shadow:0 0 0 3px rgba(37,136,229,.12)}
.erp-chart-grid{display:grid;grid-template-columns:minmax(0,2.2fr) minmax(280px,1fr);gap:16px;margin-top:16px}
.erp-chart-card{min-width:0;background:#fff;border:1px solid #dfe7f2;border-radius:12px;overflow:hidden;box-shadow:0 3px 12px rgba(25,65,110,.06)}
.erp-chart-card-header{display:flex;align-items:center;gap:11px;min-height:58px;padding:10px 18px;border-bottom:1px solid #e5edf7;background:linear-gradient(180deg,#f8fbff 0%,#eef5fd 100%)}
.erp-chart-icon{width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border-radius:9px;background:#e6f1ff;color:#1677d2;font-size:17px;font-weight:700}
.erp-chart-title{margin:0;color:#153f78;font-size:17px;font-weight:700}
.erp-chart-subtitle{margin:2px 0 0;color:#7890ad;font-size:12px}
.erp-chart-body{position:relative;padding:8px 10px 12px;min-height:400px;box-sizing:border-box}
#chart_area{width:100%!important;height:400px!important}
#chartContainer{width:100%!important;height:400px!important;margin:0!important;float:none!important}
#chartContainer .canvasjs-chart-container,#chartContainer canvas{max-width:100%}
@media(max-width:900px){.erp-chart-toolbar{align-items:stretch;flex-direction:column}.erp-year-wrap{width:100%;min-width:0}.erp-chart-grid{grid-template-columns:1fr}}
@media(max-width:600px){.erp-chart-filters{flex-direction:column;align-items:flex-start}.erp-chart-body,#chart_area,#chartContainer{min-height:320px!important;height:320px!important}.erp-chart-title{font-size:15px}}
</style>

<div class="erp-dashboard-chart">
    <div class="erp-chart-toolbar">
        <div class="erp-chart-filters">
            <label class="erp-radio">
                <input type="radio" checked="checked" name="radio" value="1" onchange="load_monthwise_data()">
                <span>Annually (Financial Yearly)</span>
            </label>
            <label class="erp-radio">
                <input type="radio" name="radio" value="0" onchange="load_todaysale()">
                <span>Today</span>
            </label>
        </div>

        <div class="erp-year-wrap">
            <select name="yr" id="yr" onchange="load_monthwise_data()">
                <?php
                foreach($result as $row){
                    $from=explode("-",$row['from_date']);
                    $to=explode("-",$row['to_date']);
                    $date=$from[0]." To ".$to[0];
                    echo '<option value="'.htmlspecialchars($row["id"]).'">'.htmlspecialchars($date).'</option>';
                }
                ?>
            </select>

            <?php
            $month=date("m");
            if($month<4){$from=date("Y")-1;$to=date("Y");}
            else{$from=date("Y");$to=date("Y")+1;}
            ?>

            <select name="month" id="month" style="display:none">
                <option value="">Select Month</option>
                <?php
                foreach($result1 as $row1){
                    if($row1["gid"]<4){
                        echo '<option value="'.htmlspecialchars($row1["gid"]).'">'.htmlspecialchars($row1['gcap']." ".$to).'</option>';
                    }else{
                        echo '<option value="'.htmlspecialchars($row1["gid"]).'">'.htmlspecialchars($row1['gcap']." ".$from).'</option>';
                    }
                }
                ?>
            </select>
            <input type="date" name="week" id="week" title="From Date" style="display:none">
        </div>
    </div>

    <div class="erp-chart-grid">
        <div class="erp-chart-card">
            <div class="erp-chart-card-header">
                <div class="erp-chart-icon">↗</div>
                <div>
                    <h3 class="erp-chart-title">Company Performance</h3>
                    <p class="erp-chart-subtitle">Sales, Purchase, and GST</p>
                </div>
            </div>
            <div class="erp-chart-body"><div id="chart_area"></div></div>
        </div>

        <div class="erp-chart-card">
            <div class="erp-chart-card-header">
                <div class="erp-chart-icon">👥</div>
                <div>
                    <h3 class="erp-chart-title">Top Parties</h3>
                    <p class="erp-chart-subtitle">Party-wise sales percentage</p>
                </div>
            </div>
            <div class="erp-chart-body"><div id="chartContainer"></div></div>
        </div>
    </div>
</div>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
document.getElementById("yr").addEventListener("change", function(){
    const selectedValue=this.value;
    if(selectedValue){window.location.reload();}
});
</script>
