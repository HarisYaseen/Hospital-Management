<?php
// Global Footer: Includes Scripts and Search Modal
?>
<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header text-white" style="background: #4b0082;">
        <h5 class="modal-title">Search Patient Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body p-4">
        
        <div class="mb-3 d-flex align-items-center">
            <span class="mr-3 font-weight-bold">Search By:</span>
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" id="searchById" name="searchType" class="custom-control-input" value="id" checked>
                <label class="custom-control-label" for="searchById">Patient ID</label>
            </div>
            <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" id="searchByName" name="searchType" class="custom-control-input" value="name">
                <label class="custom-control-label" for="searchByName">Patient Name</label>
            </div>
        </div>

        <div class="input-group mb-4">
            <input type="text" id="globalModalSearchId" class="form-control form-control-lg" placeholder="Enter Patient ID...">
            <div class="input-group-append">
                <button class="btn btn-primary" id="btnGlobalModalSearch" type="button" style="background: #4b0082; border-color: #4b0082;">Search</button>
            </div>
        </div>

        <div id="globalModalResults" style="display:none;">
            <!-- Dynamic Content -->
        </div>
        <div id="globalModalError" class="alert alert-danger" style="display:none;"></div>

      </div>
      <div class="modal-footer" id="globalModalFooter" style="display:none;">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-success" id="btnPrintModalResults">
              <i class="fas fa-print mr-2"></i> Print Details
          </button>
      </div>
    </div>
  </div>
</div>

<!-- Hidden Print Header Template -->
<div id="hiddenPrintHeaderTemplate" style="display:none;">
    <?php include '../includes/print_header.php'; ?>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    // Trigger Search on Enter Key
    $('#globalModalSearchId').on('keypress', function(e) {
        if(e.which == 13) {
            $('#btnGlobalModalSearch').click();
        }
    });

    // Switch placeholder based on search type
    $('input[name="searchType"]').change(function() {
        if ($(this).val() == 'name') {
            $('#globalModalSearchId').attr('placeholder', 'Enter Patient Name...');
        } else {
            $('#globalModalSearchId').attr('placeholder', 'Enter Patient ID...');
        }
        $('#globalModalSearchId').focus();
    });

    // Global Search Logic
    $('#btnGlobalModalSearch').click(function() {
        var query = $('#globalModalSearchId').val();
        var type = $('input[name="searchType"]:checked').val();
        if(!query) return;

        $('#globalModalResults').hide();
        $('#globalModalError').hide();

        $.ajax({
            url: 'api/get_patient_details.php',
            type: 'GET',
            data: { 
                query: query,
                type: type
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    var p = response.data;
                    
                    // Determine Assigned Doctor from latest visit
                    var assignedDoctor = 'Not Assigned';
                    if (p.visits && p.visits.length > 0 && p.visits[0].doctor_name) {
                        var docName = p.visits[0].doctor_name.trim();
                        // Avoid double "Dr." if name already has it (handle Dr., Dr, dr.)
                        var hasDr = /^dr\.?\s+/i.test(docName);
                        var prefix = hasDr ? '' : 'Dr. '; 
                        assignedDoctor = prefix + docName + (p.visits[0].doctor_designation ? ' (' + p.visits[0].doctor_designation + ')' : '');
                    }

                    var html = `
                        <div class="row mb-3 align-items-center">
                            <div class="col-md-2">
                                <span class="text-muted small d-block">Patient ID</span>
                                <span class="badge badge-primary px-3 py-2" style="background: #4b0082; font-size: 1.1rem;">${p.id}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Full Name</span>
                                <h4 class="mb-0 text-dark font-weight-bold">${p.name}</h4>
                            </div>
                            <div class="col-md-4 text-right">
                                <span class="badge badge-light border px-3 py-2" style="font-size: 0.9rem;">
                                    <strong>Age:</strong> ${p.age} | <strong>Gender:</strong> ${p.gender}
                                </span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4"><strong>Contact:</strong> ${p.contact}</div>
                            <div class="col-md-4"><strong>Address:</strong> ${p.address}</div>
                            <div class="col-md-4"><strong>Assigned Doctor:</strong> <span class="text-primary font-weight-bold">${assignedDoctor}</span></div>
                        </div>
                        <hr>
                        <h5>Visit History</h5>
                    `;
                    
                    if(p.visits && p.visits.length > 0) {
                        html += '<ul class="list-group">';
                        p.visits.forEach(function(v) {
                            html += `
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <strong>Date: ${v.visit_date}</strong>
                                    </div>
                                    <hr class="my-2">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <strong>Symptoms / Cause:</strong><br>
                                            ${v.symptoms || 'N/A'}
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <strong>Diagnosis:</strong><br>
                                            ${v.diagnosis || 'N/A'}
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Treatment:</strong><br>
                                            ${v.treatment || 'N/A'}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Medicines Prescribed:</strong><br>
                                            ${v.medicines || 'N/A'}
                                        </div>
                                    </div>
                                </li>
                            `;
                        });
                        html += '</ul>';
                    } else {
                        html += '<p>No visits found.</p>';
                    }

                    $('#globalModalResults').html(html).fadeIn();
                    $('#globalModalFooter').fadeIn();
                } else {
                    $('#globalModalError').text(response.message).fadeIn();
                }
            },
            error: function() {
                $('#globalModalError').text('Error fetching data.').fadeIn();
            }
        });
    });

    // Print Functionality
    $('#btnPrintModalResults').click(function() {
        var printContents = $('#globalModalResults').html();
        
        // Prepare Header: Clone and fix image URL to be absolute
        var $headerClone = $('#hiddenPrintHeaderTemplate').clone();
        $headerClone.find('img').each(function() {
            $(this).attr('src', $(this).prop('src')); // Converts relative to absolute
        });
        
        // Remove d-none for the print window so it shows up
        $headerClone.find('.d-none').removeClass('d-none');
        var headerHtml = $headerClone.html();

        var printWindow = window.open('', '', 'height=600,width=800');
        
        printWindow.document.write('<html><head><title>Patient Record</title>');
        printWindow.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
        printWindow.document.write('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">');
        printWindow.document.write('<style>');
        printWindow.document.write('body { font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; padding: 40px; color: #333; }');
        printWindow.document.write('.badge-primary { background-color: #4b0082 !important; color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
        printWindow.document.write('.badge-light { background-color: #f8f9fa !important; border: 1px solid #dee2e6 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
        printWindow.document.write('.text-primary { color: #4b0082 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }');
        printWindow.document.write('.list-group-item { border: 1px solid #ddd !important; margin-bottom: 5px; }');
        printWindow.document.write('h4, h5 { color: #4b0082; font-weight: bold; }');
        printWindow.document.write('.row { display: flex; flex-wrap: wrap; margin-right: -15px; margin-left: -15px; }');
        printWindow.document.write('.col-md-2 { flex: 0 0 16.666667%; max-width: 16.666667%; }');
        printWindow.document.write('.col-md-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }');
        printWindow.document.write('.col-md-6 { flex: 0 0 50%; max-width: 50%; }');
        printWindow.document.write('.text-right { text-align: right; }');
        printWindow.document.write('.mb-3 { margin-bottom: 1rem !important; }');
        printWindow.document.write('@media print { body { padding: 0; } .no-print { display: none; } }');
        printWindow.document.write('</style></head><body>');
        
        // Inject Dynamic Header
        printWindow.document.write(headerHtml);

        printWindow.document.write('<div class="container-fluid">');
        printWindow.document.write(printContents);
        printWindow.document.write('</div>');
        printWindow.document.write('<div class="mt-5 pt-4 text-right border-top small text-muted">');
        printWindow.document.write('  Generated by HMS System | Date: ' + new Date().toLocaleString());
        printWindow.document.write('</div>');
        printWindow.document.write('</body></html>');
        
        printWindow.document.close();
        
        // Wait for resources and allow print window to stabilize
        setTimeout(function() {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }, 750);
    });

    // Clear modal on close
    $('#searchModal').on('hidden.bs.modal', function () {
        $('#globalModalSearchId').val('');
        $('#globalModalResults').hide().empty();
        $('#globalModalError').hide().empty();
        $('#globalModalFooter').hide();
    });
});
</script>
