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
                            <h4 class="card-title mb-0">Update Tiket Serpo</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="border rounded p-2 bg-light">
                                            <small class="text-muted">Tanggal</small>
                                            <h5 class="mb-0"><?= date('l, d F Y'); ?></h5>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border rounded p-2 bg-light">
                                            <small class="text-muted">Tim</small>
                                            <h5 class="mb-0"><?= isset($timAlias) ? htmlspecialchars($timAlias) : '-'; ?></h5>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="border rounded p-3" style="background: #f8f9fa;">
                                        <h6 class="text-muted mb-3">Ringkasan Insiden</h6>
                                        
                                        <div class="mb-2">
                                            <span class="text-primary fw-bold">Total insiden :</span> 
                                            <span class="fs-5" id="totalIncidents">0</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="text-success fw-bold">Insiden selesai :</span> 
                                            <span class="fs-5" id="closedIncidents">0</span>
                                        </div>
                                        <div class="mb-2">
                                            <span class="text-warning fw-bold">Insiden antri :</span> 
                                            <span class="fs-5" id="openIncidents">0</span>
                                        </div>
                                        <div class="mt-3 p-tbl">
                                            <small class="text-muted">Deskripsi kendala tiket aging : <em></em></small>
                                            <small class="text-muted">Material icon terpakai : <em></em></small>
                                            <small class="text-muted">Catatan : <em></em></small>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT for Update Tiket Serpo -->
<script>
$(document).ready(function() {
    // Fetch and display incident summary
    function loadSerpoSummary() {
        const role = '<?= strtolower((string)($_SESSION['role'] ?? '')) ?>';
        const allowedRoles = ['superadmin', 'noc ritel', 'team leader', 'pemeliharaan ritel', 'noc corpo', 'helpdesk', 'guest 1', 'admin mitra'];
        
        if (!allowedRoles.includes(role)) {
            return;
        }
        
        $.ajax({
            url: 'MonitoringTimSerpo/stats',
            type: 'GET',
            dataType: 'json',
            cache: false,
            success: function(data) {
                if (data && data.incident_teams && data.incident_teams.length > 0) {
                    // Use first team or find Serpo team
                    const teamData = data.incident_teams.find(t => t.tim && t.tim.includes('Serpo')) || data.incident_teams[0];
                    
                    if (teamData) {
                        const totalIncidents = (teamData.total_pending || 0) + (teamData.total_onprogress || 0);
                        const closedIncidents = 0; // Will be computed from tiket status
                        const openIncidents = totalIncidents; // pending + onprogress = "antri"
                        
                        $('#totalIncidents').text(totalIncidents);
                        $('#openIncidents').text(openIncidents);
                        // Closed/solved would need separate count - showing 0 for now
                        $('#closedIncidents').text('0');
                    }
                }
            },
            error: function() {
                // Keep defaults
            }
        });
    }
    
    loadSerpoSummary();
});
</script>