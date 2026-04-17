<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?= $this->include('partials/alerts') ?>

<!-- Page Header -->
<section class="py-4 text-white" style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
    <div class="container">
        <h1 class="fw-bold mb-1" style="font-family:'Cinzel',serif; font-size:1.5rem;">
            <i class="bi bi-flower1 me-2"></i>Vazhipads &amp; Poojas
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="<?= site_url('/') ?>" class="text-white opacity-75 text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active text-white">Vazhipads</li>
            </ol>
        </nav>
    </div>
</section>

<?php if (!$isLoggedIn): ?>
<!-- ═══════════════════════════════════════════════════════════
     PUBLIC VIEW — Not logged in: show vazhipad listing
     ═══════════════════════════════════════════════════════════ -->

<section class="py-5" style="background:#FFF8E7;">
    <div class="container">

        <!-- Login CTA banner -->
        <div class="alert d-flex align-items-center gap-3 mb-4 border-0 shadow-sm"
             style="background:linear-gradient(90deg,#fff8e7,#fff3cd);">
            <i class="bi bi-info-circle-fill fs-4" style="color:#C96A2B;flex-shrink:0;"></i>
            <div class="flex-grow-1">
                <strong>Want to book a vazhipad?</strong>
                <span class="ms-1">Please
                    <a href="<?= site_url('login') ?>" class="fw-semibold" style="color:#7B1E1E;">sign in</a>
                    or
                    <a href="<?= site_url('register') ?>" class="fw-semibold" style="color:#7B1E1E;">create an account</a>
                    to make a booking.
                </span>
            </div>
            <a href="<?= site_url('login') ?>" class="btn btn-sm text-white flex-shrink-0"
               style="background:linear-gradient(90deg,#7B1E1E,#C96A2B);">
                Sign In
            </a>
        </div>

        <!-- Vazhipad table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header py-3" style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="bi bi-flower1 me-2"></i>Available Vazhipads &amp; Poojas
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($vazhipads)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-flower1 fs-1 d-block mb-2 opacity-50"></i>
                        <p class="mb-0">No vazhipads available at the moment.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="vazhipad-public-table">
                        <thead style="background:#f5e6cc;">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Vazhipad / Pooja</th>
                                <th>Deity / Temple</th>
                                <th>Timing</th>
                                <th class="text-end pe-3">Amount (₹)</th>
                                <th class="text-center">Book</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vazhipads as $i => $v): ?>
                            <tr>
                                <td class="ps-3 text-muted small"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold" style="color:#7B1E1E;">
                                        <?= esc($v['name']) ?>
                                    </div>
                                    <?php if (!empty($v['description'])): ?>
                                    <div class="text-muted small">
                                        <?= esc(mb_substr(strip_tags($v['description']), 0, 80)) ?>…
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <?= esc($v['devotee_name'] ?? '—') ?>
                                </td>
                                <td class="small text-muted">
                                    <?php if (!empty($v['timing'])): ?>
                                    <i class="bi bi-clock me-1"></i><?= esc($v['timing']) ?>
                                    <?php else: ?>—<?php endif; ?>
                                </td>
                                <td class="text-end pe-3 fw-bold" style="color:#C96A2B;">
                                    ₹<?= number_format((float)$v['price'], 2) ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= site_url('login') ?>"
                                       class="btn btn-sm text-white"
                                       style="background:linear-gradient(90deg,#D4AF37,#C96A2B);">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>Login to Book
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<?php $extraJs = '<script>
$(document).ready(function(){
    if($("#vazhipad-public-table").length){
        $("#vazhipad-public-table").DataTable({
            pageLength: 15,
            order: [[0,"asc"]],
            columnDefs: [{ orderable: false, targets: [5] }]
        });
    }
});
</script>'; ?>

<?php else: ?>
<!-- ═══════════════════════════════════════════════════════════
     LOGGED-IN VIEW — Booking form
     ═══════════════════════════════════════════════════════════ -->

<style>
html, body { overflow-x: hidden; }
.vz-page { background: #FFF8E7; min-height: 70vh; }
.person-card .card-header { background: linear-gradient(135deg,#7B1E1E,#C96A2B); }
.deity-block { background: #fff; border-radius: 6px; }
.summary-item-card { border-left: 3px solid #C96A2B; }
@media (min-width: 992px) { .summary-sticky { position: sticky; top: 80px; } }
</style>

<div class="vz-page py-4">
    <div class="container">
        <div class="row g-4">

            <!-- LEFT: Form -->
            <div class="col-12 col-lg-6">

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-3">
                        <label class="form-label fw-semibold small mb-1">
                            <i class="bi bi-calendar3 me-1" style="color:#C96A2B;"></i>Vazhipadu Date
                        </label>
                        <input type="date" id="global-date" class="form-control form-control-sm"
                               value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>"
                               style="max-width:200px;">
                    </div>
                </div>

                <div id="persons-container"></div>

                <button type="button" id="btn-add-person"
                        class="btn btn-outline-secondary btn-sm w-100 mb-3">
                    <i class="bi bi-person-plus me-1"></i>Add More Persons
                </button>

                <div id="confirm-section" style="display:none;">
                    <button type="button" id="btn-confirm"
                            class="btn btn-lg w-100 fw-semibold text-white"
                            style="background:linear-gradient(90deg,#7B1E1E,#C96A2B);">
                        <i class="bi bi-check2-circle me-2"></i>Confirm Booking
                    </button>
                </div>

            </div>

            <!-- RIGHT: Summary -->
            <div class="col-12 col-lg-6">
                <div class="summary-sticky">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header text-white py-3"
                             style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                            <h6 class="mb-0 fw-bold">
                                <i class="bi bi-receipt me-2"></i>Booking Summary
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div id="summary-list" class="p-3">
                                <p class="text-muted small text-center mb-0 py-3">
                                    Select vazhipads to see summary
                                </p>
                            </div>
                            <div class="border-top px-3 py-2">
                                <div class="d-flex justify-content-between small">
                                    <span class="text-muted">Total (in Rs)</span>
                                    <span id="summary-total" class="fw-semibold">0</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>Courier charges (in Rs)</span>
                                    <span>0</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold mt-1">
                                    <span>Grand Total (in Rs)</span>
                                    <span id="summary-grand" style="color:#7B1E1E;">0</span>
                                </div>
                            </div>
                            <div class="px-3 pb-3">
                                <button type="button" id="btn-clear"
                                        class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i>Clear all
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- PHP data -->
<script id="vz-data" type="application/json"><?= json_encode([
    'devotees'   => array_map(fn($d) => ['id' => (string)$d['id'], 'name' => strtoupper($d['name'])], $devotees),
    'nakshatras' => array_values($nakshatras),
    'csrfName'   => csrf_token(),
    'csrfHash'   => csrf_hash(),
    'baseUrl'    => site_url('/'),
]) ?></script>

<script>
window.addEventListener('load', function () {
    if (typeof jQuery === 'undefined') { console.error('jQuery not loaded'); return; }
    var $ = jQuery;
    var D = JSON.parse(document.getElementById('vz-data').textContent);
    var BASE = D.baseUrl;
    var persons = [], seq = 0;

    function nakshatraOpts() {
        var h = '<option value="">-- Select Star --</option>';
        D.nakshatras.forEach(function(n) {
            h += '<option value="'+x(n.ml)+'" data-en="'+x(n.en)+'">'+x(n.ml)+' ('+x(n.en)+')</option>';
        });
        return h;
    }

    function devoteeOpts() {
        var h = '<option value="">-- Select Temple / Deity --</option>';
        D.devotees.forEach(function(d) { h += '<option value="'+d.id+'">'+x(d.name)+'</option>'; });
        return h;
    }

    function deityBlockHtml(pid, dsid) {
        return '<div class="deity-block border rounded p-2 mb-2" id="db-'+pid+'-'+dsid+'">'
            +'<div class="d-flex align-items-center gap-2 mb-2">'
            +'<select class="form-select form-select-sm deity-select" style="min-width:0;" data-pid="'+pid+'" data-dsid="'+dsid+'">'+devoteeOpts()+'</select>'
            +'<button type="button" class="btn btn-sm btn-outline-danger flex-shrink-0 btn-remove-deity" data-pid="'+pid+'" data-dsid="'+dsid+'" style="display:none;"><i class="bi bi-x-lg"></i></button>'
            +'</div>'
            +'<div class="deity-vz-list" id="dvl-'+pid+'-'+dsid+'" style="display:none;"></div>'
            +'</div>';
    }

    function personCardHtml(pid) {
        return '<div class="card border-0 shadow-sm mb-3 person-card" id="pc-'+pid+'">'
            +'<div class="card-header d-flex justify-content-between align-items-center py-2">'
            +'<h6 class="mb-0 text-white fw-bold small"><i class="bi bi-person me-1"></i>Person Details</h6>'
            +'<button type="button" class="btn btn-sm btn-close btn-close-white btn-remove-person" data-pid="'+pid+'" style="display:none;"></button>'
            +'</div>'
            +'<div class="card-body p-3">'
            +'<div class="row g-2 mb-3">'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Star (Nakshatra) <span class="text-danger">*</span></label>'
            +'<select class="form-select form-select-sm person-star" data-pid="'+pid+'" style="font-family:\'Noto Sans Malayalam\',sans-serif;">'+nakshatraOpts()+'</select></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Name <span class="text-danger">*</span></label>'
            +'<input type="text" class="form-control form-control-sm person-name" data-pid="'+pid+'" placeholder="Full name"></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Phone</label>'
            +'<input type="tel" class="form-control form-control-sm person-phone" data-pid="'+pid+'" placeholder="+91 XXXXX XXXXX"></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Email</label>'
            +'<input type="email" class="form-control form-control-sm person-email" data-pid="'+pid+'" placeholder="email@example.com"></div>'
            +'</div>'
            +'<label class="form-label small fw-semibold mb-1">Select Temple &amp; Vazhipadu</label>'
            +'<div id="dbc-'+pid+'"></div>'
            +'<button type="button" class="btn btn-sm btn-outline-secondary mt-1 btn-add-deity" data-pid="'+pid+'"><i class="bi bi-plus-circle me-1"></i>Add Another Deity</button>'
            +'</div></div>';
    }

    function addPerson() {
        seq++;
        var pid = seq;
        persons.push({pid:pid,name:'',star:'',starEn:'',phone:'',email:'',deitySelections:[]});
        $('#persons-container').append(personCardHtml(pid));
        addDeityToPerson(pid);
        refreshPersonRemove();
    }

    function refreshPersonRemove() {
        var $c = $('.person-card');
        $c.find('.btn-remove-person').toggle($c.length > 1);
    }

    function addDeityToPerson(pid) {
        var p = getP(pid); if (!p) return;
        var dsid = p.deitySelections.length;
        p.deitySelections.push({did:'',dname:'',vazhipads:{}});
        $('#dbc-'+pid).append(deityBlockHtml(pid, dsid));
        refreshDeityRemove(pid);
    }

    function refreshDeityRemove(pid) {
        var $b = $('#dbc-'+pid+' .deity-block');
        $b.find('.btn-remove-deity').toggle($b.length > 1);
    }

    function getP(pid) { return persons.find(function(p){return p.pid===pid;}); }

    $(document).on('input',  '.person-name',  function(){var p=getP(parseInt($(this).data('pid')));if(p){p.name=$(this).val().trim();refreshSummary();}});
    $(document).on('change', '.person-star',  function(){var p=getP(parseInt($(this).data('pid')));if(p){p.star=$(this).val();p.starEn=$(this).find('option:selected').data('en')||'';refreshSummary();}});
    $(document).on('input',  '.person-phone', function(){var p=getP(parseInt($(this).data('pid')));if(p)p.phone=$(this).val().trim();});
    $(document).on('input',  '.person-email', function(){var p=getP(parseInt($(this).data('pid')));if(p)p.email=$(this).val().trim();});

    $(document).on('change', '.deity-select', function(){
        var pid=parseInt($(this).data('pid')),dsid=parseInt($(this).data('dsid'));
        var did=$(this).val(),dname=$(this).find('option:selected').text().trim();
        var p=getP(pid);if(!p||!p.deitySelections[dsid])return;
        p.deitySelections[dsid].did=did;p.deitySelections[dsid].dname=dname;p.deitySelections[dsid].vazhipads={};
        var $dvl=$('#dvl-'+pid+'-'+dsid);$dvl.hide().empty();
        if(!did){refreshSummary();return;}
        $dvl.html('<div class="text-muted small py-1"><i class="bi bi-hourglass-split me-1"></i>Loading...</div>').show();
        $.ajax({url:BASE+'vazhipads/by-devotee',type:'GET',data:{devotee_id:did},dataType:'json',
            success:function(data){
                $dvl.empty();
                if(!data||!data.length){$dvl.html('<div class="text-muted small py-1">No vazhipads available.</div>');refreshSummary();return;}
                data.forEach(function(v){
                    var pr=parseFloat(v.price).toFixed(2);
                    p.deitySelections[dsid].vazhipads[v.id]={name:v.name,price:parseFloat(v.price),checked:false};
                    $dvl.append('<div class="form-check mb-1"><input class="form-check-input vz-check" type="checkbox"'
                        +' id="vz'+pid+'_'+dsid+'_'+v.id+'" value="'+v.id+'"'
                        +' data-pid="'+pid+'" data-dsid="'+dsid+'">'
                        +'<label class="form-check-label small" for="vz'+pid+'_'+dsid+'_'+v.id+'">'+x(v.name)+' &mdash; <strong>&#8377;'+pr+'</strong></label></div>');
                });
                refreshSummary();
            },
            error:function(){$dvl.html('<div class="text-danger small py-1">Failed to load. Try again.</div>');}
        });
    });

    $(document).on('change','.vz-check',function(){
        var pid=parseInt($(this).data('pid')),dsid=parseInt($(this).data('dsid')),vid=$(this).val();
        var p=getP(pid);if(!p||!p.deitySelections[dsid]||!p.deitySelections[dsid].vazhipads[vid])return;
        p.deitySelections[dsid].vazhipads[vid].checked=$(this).is(':checked');
        refreshSummary();
    });

    $(document).on('click','.btn-add-deity',function(){addDeityToPerson(parseInt($(this).data('pid')));});
    $(document).on('click','.btn-remove-deity',function(){
        var pid=parseInt($(this).data('pid')),dsid=parseInt($(this).data('dsid'));
        var p=getP(pid);if(p)p.deitySelections.splice(dsid,1);
        $('#db-'+pid+'-'+dsid).remove();
        $('#dbc-'+pid+' .deity-block').each(function(i){
            $(this).attr('id','db-'+pid+'-'+i);
            $(this).find('[data-dsid]').attr('data-dsid',i);
            $(this).find('.deity-vz-list').attr('id','dvl-'+pid+'-'+i);
        });
        refreshDeityRemove(pid);refreshSummary();
    });

    $('#btn-add-person').on('click',addPerson);
    $(document).on('click','.btn-remove-person',function(){
        var pid=parseInt($(this).data('pid'));
        persons=persons.filter(function(p){return p.pid!==pid;});
        $('#pc-'+pid).remove();refreshPersonRemove();refreshSummary();
    });

    $('#global-date').on('change',refreshSummary);

    function refreshSummary(){
        var $list=$('#summary-list');$list.empty();
        var total=0,hasRows=false,date=$('#global-date').val()||'—';
        persons.forEach(function(p){
            p.deitySelections.forEach(function(ds){
                var checked=Object.values(ds.vazhipads).filter(function(v){return v.checked;});
                if(!checked.length)return;
                var vzTotal=checked.reduce(function(s,v){return s+v.price;},0);
                var vzNames=checked.map(function(v){return x(v.name);}).join(', ');
                hasRows=true;total+=vzTotal;
                $list.append('<div class="summary-item-card rounded p-2 mb-2 bg-light">'
                    +'<div class="d-flex justify-content-between align-items-start">'
                    +'<div style="min-width:0;">'
                    +'<div class="fw-semibold small">'+(p.name?x(p.name):'<span class="text-muted">—</span>')+'</div>'
                    +'<div class="text-muted small">'+(ds.dname?x(ds.dname):'—')+'</div>'
                    +(p.star?'<div class="small" style="font-family:\'Noto Sans Malayalam\',sans-serif;">'+x(p.star)+'</div>':'')
                    +'<div class="text-muted small text-truncate">'+vzNames+'</div>'
                    +'<div class="text-muted small">'+x(date)+'</div>'
                    +'</div>'
                    +'<div class="fw-bold ms-2 flex-shrink-0" style="color:#7B1E1E;">&#8377;'+vzTotal.toFixed(2)+'</div>'
                    +'</div></div>');
            });
        });
        if(!hasRows){
            $list.html('<p class="text-muted small text-center mb-0 py-3">Select vazhipads to see summary</p>');
            $('#summary-total,#summary-grand').text('0');$('#confirm-section').hide();return;
        }
        $('#summary-total,#summary-grand').text(total.toFixed(2));$('#confirm-section').show();
    }

    $('#btn-clear').on('click',function(){
        if(!confirm('Clear all booking data?'))return;
        persons=[];seq=0;$('#persons-container').empty();addPerson();refreshSummary();
    });

    $('#btn-confirm').on('click',function(){
        var date=$('#global-date').val();
        if(!date){alert('Please select a booking date.');return;}
        var payload=[],valid=true,msg='';
        persons.forEach(function(p){
            p.deitySelections.forEach(function(ds){
                var checked=Object.entries(ds.vazhipads).filter(function(e){return e[1].checked;}).map(function(e){return{id:e[0],name:e[1].name,price:e[1].price};});
                if(!checked.length)return;
                if(!p.name){valid=false;msg='Please enter a name for all persons.';return;}
                if(!p.star){valid=false;msg='Please select a star for all persons.';return;}
                if(!ds.did){valid=false;msg='Please select a temple for all deity selections.';return;}
                payload.push({devoteeId:ds.did,devoteeName:ds.dname,date:date,vazhipads:checked,persons:[{name:p.name,star:p.star,starEn:p.starEn,phone:p.phone,email:p.email}]});
            });
        });
        if(!payload.length){alert('Please select at least one vazhipad.');return;}
        if(!valid){alert(msg);return;}
        Swal.fire({title:'Confirm Booking?',html:'Submit <strong>'+payload.length+'</strong> booking item(s)?',icon:'question',showCancelButton:true,confirmButtonColor:'#7B1E1E',confirmButtonText:'Yes, Confirm',cancelButtonText:'Cancel'})
        .then(function(r){
            if(!r.isConfirmed)return;
            var $f=$('<form method="post">').attr('action',BASE+'booking/confirm-direct');
            $f.append($('<input type="hidden">').attr('name',D.csrfName).val(D.csrfHash));
            $f.append($('<input type="hidden" name="booking_data">').val(JSON.stringify(payload)));
            $('body').append($f);$f.submit();
        });
    });

    function x(s){if(s==null)return'';return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');}

    addPerson();
});
</script>

<?php endif; ?>

<?= $this->endSection() ?>
