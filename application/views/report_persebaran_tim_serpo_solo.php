<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Update Tiket Serpo</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Report</a></li>
                                <li class="breadcrumb-item active">Update Tiket Serpo</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 me-2">Update Tiket Serpo (mitra)</h4>
                            <div class="flex-shrink-0 ms-auto">
                                <button type="button" class="btn btn-primary" id="copyReportBtn">Copy</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <textarea id="reportSerpoText" class="form-control" rows="20" style="font-family: monospace; white-space: pre-wrap; min-height: 400px;" readonly>Update Tiket Serpo (mitra)

<?= date('l, d F Y'); ?>
=========================================

<?= isset($timAlias) ? htmlspecialchars($timAlias) : '-' ?>
• Total insiden : 0
• Insiden selesai : 0
• Insiden antri : 0
• Deskripsi kendala tiket aging : (kosongkan)
• Material icon terpakai : (kosongkan)
• Catatan : (kosongkan)</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function loadSerpoSummary() {
        $.ajax({
            url: 'MonitoringTimSerpo/stats',
            type: 'GET',
            dataType: 'json',
            cache: false,
            success: function(data) {
                if (data && data.incident_teams) {
                    const teamData = data.incident_teams.find(t => t.tim && t.tim.includes('Serpo')) || data.incident_teams[0];
                    if (teamData) {
                        const text = `Update Tiket Serpo (mitra)

<?= date('l, d F Y'); ?>
=========================================

${teamData.tim || '-'}
• Total insiden : ${teamData.total || 0}
• Insiden selesai : ${teamData.closed || 0}
• Insiden antri : ${teamData.open || 0}
• Deskripsi kendala tiket aging : (kosongkan)
• Material icon terpakai : (kosongkan)
• Catatan : (kosongkan)`;
                        $('#reportSerpoText').val(text);
                    }
                }
            }
        });
    }
    loadSerpoSummary();

    document.getElementById('copyReportBtn')?.addEventListener('click', function () {
        const textarea = document.getElementById('reportSerpoText');
        textarea.focus();
        textarea.select();
        document.execCommand('copy');
    });
});
</script>
