<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Walk-in Booking</h4>
    <a href="<?= site_url('temple-admin/bookings') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<?= $this->include('partials/alerts') ?>

<div class="row g-3">

    <!-- LEFT: Form -->
    <div class="col-12 col-xl-5">

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-3">
                <label class="form-label fw-semibold small">Vazhipadu Date <span class="text-danger">*</span></label>
                <input type="date" id="walkin-date" class="form-control form-control-sm"
                       value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>"
                       style="max-width:180px;">
            </div>
        </div>

        <div id="walkin-persons"></div>

        <button type="button" id="btn-walkin-add-person"
                class="btn btn-sm btn-outline-secondary w-100 mb-3">
            <i class="bi bi-person-plus me-1"></i>Add More Persons
        </button>

        <div id="walkin-submit-section" style="display:none;">
            <button type="button" id="btn-walkin-submit"
                    class="btn w-100 text-white fw-semibold"
                    style="background:linear-gradient(90deg,#7B1E1E,#C96A2B);">
                <i class="bi bi-check2-circle me-2"></i>Create &amp; Approve Booking
            </button>
        </div>
    </div>

    <!-- RIGHT: Live Summary -->
    <div class="col-12 col-xl-7">
        <div class="card border-0 shadow-sm sticky-top" style="top:70px;">
            <div class="card-header text-white py-2" style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">
                <h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Booking Summary</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-2">#</th>
                                <th>Temple</th>
                                <th>Name</th>
                                <th>Date</th>
                                <th>Star</th>
                                <th>Pooja(s)</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody id="walkin-summary-body">
                            <tr><td colspan="7" class="text-center text-muted py-4 small">Fill in the form to see summary</td></tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="fw-semibold ps-2 small">Total (in Rs)</td>
                                <td colspan="2" class="text-end fw-bold small" id="walkin-total">0</td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="5" class="fw-bold ps-2 small">Grand Total (in Rs)</td>
                                <td colspan="2" class="text-end fw-bold small" id="walkin-grand">0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- PHP data block — read by JS after load -->
<script id="walkin-data" type="application/json"><?= json_encode([
    'devotees'   => array_map(fn($d) => ['id' => (string)$d['id'], 'name' => strtoupper($d['name'])], $devotees),
    'nakshatras' => array_values($nakshatras),
    'csrfName'   => csrf_token(),
    'csrfHash'   => csrf_hash(),
    'baseUrl'    => site_url('/'),
    'submitUrl'  => site_url('temple-admin/bookings'),
]) ?></script>

<!-- Script runs after window.load so jQuery is guaranteed available -->
<script>
window.addEventListener('load', function () {
    if (typeof jQuery === 'undefined') { console.error('jQuery not loaded'); return; }
    var $ = jQuery;

    var D    = JSON.parse(document.getElementById('walkin-data').textContent);
    var BASE = D.baseUrl;

    var persons = [], personSeq = 0;

    function nakshatraOpts() {
        var h = '<option value="">-- Select Star --</option>';
        D.nakshatras.forEach(function(n) {
            h += '<option value="'+x(n.ml)+'" data-en="'+x(n.en)+'">'+x(n.ml)+' ('+x(n.en)+')</option>';
        });
        return h;
    }

    function devoteeOpts() {
        var h = '<option value="">-- Select Temple / Deity --</option>';
        D.devotees.forEach(function(d) {
            h += '<option value="'+d.id+'">'+x(d.name)+'</option>';
        });
        return h;
    }

    function deityBlockHtml(pid, dsid) {
        return '<div class="deity-block border rounded p-2 mb-2 bg-white" id="wdb-'+pid+'-'+dsid+'">'
            +'<div class="d-flex gap-2 align-items-center mb-2">'
            +'<select class="form-select form-select-sm w-deity-select flex-grow-1" data-pid="'+pid+'" data-dsid="'+dsid+'">'+devoteeOpts()+'</select>'
            +'<button type="button" class="btn btn-sm btn-outline-danger w-btn-remove-deity" data-pid="'+pid+'" data-dsid="'+dsid+'" style="display:none;"><i class="bi bi-x-lg"></i></button>'
            +'</div>'
            +'<div class="w-deity-vz-list" id="wdvl-'+pid+'-'+dsid+'" style="display:none;max-height:200px;overflow-y:auto;"></div>'
            +'</div>';
    }

    function personCardHtml(pid) {
        return '<div class="card border-0 shadow-sm mb-3 w-person-card" id="wpc-'+pid+'">'
            +'<div class="card-header d-flex justify-content-between align-items-center py-2" style="background:linear-gradient(135deg,#7B1E1E,#C96A2B);">'
            +'<h6 class="mb-0 text-white fw-bold small"><i class="bi bi-person me-1"></i>Person Details</h6>'
            +'<button type="button" class="btn btn-sm btn-close btn-close-white w-btn-remove-person" data-pid="'+pid+'" style="display:none;"></button>'
            +'</div>'
            +'<div class="card-body p-3">'
            +'<div class="row g-2 mb-3">'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Star <span class="text-danger">*</span></label>'
            +'<select class="form-select form-select-sm w-person-star" data-pid="'+pid+'" style="font-family:\'Noto Sans Malayalam\',sans-serif;">'+nakshatraOpts()+'</select></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Name <span class="text-danger">*</span></label>'
            +'<input type="text" class="form-control form-control-sm w-person-name" data-pid="'+pid+'" placeholder="Full name"></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Phone</label>'
            +'<input type="tel" class="form-control form-control-sm w-person-phone" data-pid="'+pid+'" placeholder="+91 XXXXX XXXXX"></div>'
            +'<div class="col-12 col-sm-6"><label class="form-label small fw-semibold mb-1">Email</label>'
            +'<input type="email" class="form-control form-control-sm w-person-email" data-pid="'+pid+'" placeholder="email@example.com"></div>'
            +'</div>'
            +'<label class="form-label small fw-semibold mb-1">Select Temple &amp; Vazhipadu</label>'
            +'<div class="w-deity-blocks" id="wdbc-'+pid+'"></div>'
            +'<button type="button" class="btn btn-sm btn-outline-secondary mt-1 w-btn-add-deity" data-pid="'+pid+'">'
            +'<i class="bi bi-plus-circle me-1"></i>Add Another Deity</button>'
            +'</div></div>';
    }

    function addPerson() {
        personSeq++;
        var pid = personSeq;
        persons.push({ pid:pid, name:'', star:'', starEn:'', phone:'', email:'', deitySelections:[] });
        $('#walkin-persons').append(personCardHtml(pid));
        addDeityToPerson(pid);
        refreshPersonRemove();
    }

    function refreshPersonRemove() {
        var $c = $('.w-person-card');
        $c.find('.w-btn-remove-person').toggle($c.length > 1);
    }

    function addDeityToPerson(pid) {
        var p = getPerson(pid); if (!p) return;
        var dsid = p.deitySelections.length;
        p.deitySelections.push({ did:'', dname:'', vazhipads:{} });
        $('#wdbc-'+pid).append(deityBlockHtml(pid, dsid));
        refreshDeityRemove(pid);
    }

    function refreshDeityRemove(pid) {
        var $b = $('#wdbc-'+pid+' .deity-block');
        $b.find('.w-btn-remove-deity').toggle($b.length > 1);
    }

    function getPerson(pid) { return persons.find(function(p){ return p.pid===pid; }); }

    $(document).on('input',  '.w-person-name',  function(){ var p=getPerson(parseInt($(this).data('pid'))); if(p){p.name=$(this).val().trim(); refreshSummary();} });
    $(document).on('change', '.w-person-star',  function(){ var p=getPerson(parseInt($(this).data('pid'))); if(p){p.star=$(this).val(); p.starEn=$(this).find('option:selected').data('en')||''; refreshSummary();} });
    $(document).on('input',  '.w-person-phone', function(){ var p=getPerson(parseInt($(this).data('pid'))); if(p) p.phone=$(this).val().trim(); });
    $(document).on('input',  '.w-person-email', function(){ var p=getPerson(parseInt($(this).data('pid'))); if(p) p.email=$(this).val().trim(); });

    $(document).on('change', '.w-deity-select', function() {
        var pid=parseInt($(this).data('pid')), dsid=parseInt($(this).data('dsid'));
        var did=$(this).val(), dname=$(this).find('option:selected').text().trim();
        var p=getPerson(pid); if(!p||!p.deitySelections[dsid]) return;
        p.deitySelections[dsid].did=did; p.deitySelections[dsid].dname=dname; p.deitySelections[dsid].vazhipads={};
        var $dvl=$('#wdvl-'+pid+'-'+dsid); $dvl.hide().empty();
        if(!did){refreshSummary();return;}
        $dvl.html('<div class="text-muted small py-1"><i class="bi bi-hourglass-split me-1"></i>Loading...</div>').show();
        $.ajax({ url:BASE+'vazhipads/by-devotee', type:'GET', data:{devotee_id:did}, dataType:'json',
            success:function(data){
                $dvl.empty();
                if(!data||!data.length){$dvl.html('<div class="text-muted small py-1">No vazhipads available.</div>');refreshSummary();return;}
                data.forEach(function(v){
                    var pr=parseFloat(v.price).toFixed(2);
                    p.deitySelections[dsid].vazhipads[v.id]={name:v.name,price:parseFloat(v.price),checked:false};
                    $dvl.append('<div class="form-check mb-1"><input class="form-check-input w-vz-check" type="checkbox"'
                        +' id="wvz'+pid+'_'+dsid+'_'+v.id+'" value="'+v.id+'"'
                        +' data-pid="'+pid+'" data-dsid="'+dsid+'"'
                        +' data-name="'+x(v.name)+'" data-price="'+pr+'">'
                        +'<label class="form-check-label small" for="wvz'+pid+'_'+dsid+'_'+v.id+'">'+x(v.name)+' &mdash; &#8377;'+pr+'</label></div>');
                });
                refreshSummary();
            },
            error:function(){$dvl.html('<div class="text-danger small py-1">Failed to load.</div>');}
        });
    });

    $(document).on('change', '.w-vz-check', function(){
        var pid=parseInt($(this).data('pid')), dsid=parseInt($(this).data('dsid')), vid=$(this).val();
        var p=getPerson(pid); if(!p||!p.deitySelections[dsid]||!p.deitySelections[dsid].vazhipads[vid]) return;
        p.deitySelections[dsid].vazhipads[vid].checked=$(this).is(':checked');
        refreshSummary();
    });

    $(document).on('click', '.w-btn-add-deity', function(){ addDeityToPerson(parseInt($(this).data('pid'))); });

    $(document).on('click', '.w-btn-remove-deity', function(){
        var pid=parseInt($(this).data('pid')), dsid=parseInt($(this).data('dsid'));
        var p=getPerson(pid); if(p) p.deitySelections.splice(dsid,1);
        $('#wdb-'+pid+'-'+dsid).remove();
        $('#wdbc-'+pid+' .deity-block').each(function(i){
            $(this).attr('id','wdb-'+pid+'-'+i);
            $(this).find('[data-dsid]').attr('data-dsid',i);
            $(this).find('.w-deity-vz-list').attr('id','wdvl-'+pid+'-'+i);
        });
        refreshDeityRemove(pid); refreshSummary();
    });

    $('#btn-walkin-add-person').on('click', addPerson);

    $(document).on('click', '.w-btn-remove-person', function(){
        var pid=parseInt($(this).data('pid'));
        persons=persons.filter(function(p){return p.pid!==pid;});
        $('#wpc-'+pid).remove(); refreshPersonRemove(); refreshSummary();
    });

    $('#walkin-date').on('change', refreshSummary);

    function refreshSummary() {
        var $b=$('#walkin-summary-body'); $b.empty();
        var total=0, rowNum=0, hasRows=false;
        var date=$('#walkin-date').val()||'—';
        persons.forEach(function(p){
            p.deitySelections.forEach(function(ds){
                var checked=Object.values(ds.vazhipads).filter(function(v){return v.checked;});
                if(!checked.length) return;
                var vzTotal=checked.reduce(function(s,v){return s+v.price;},0);
                var vzNames=checked.map(function(v){return x(v.name);}).join(', ');
                var dname=ds.dname?x(ds.dname):'<span class="text-muted">—</span>';
                var pname=p.name?x(p.name):'<span class="text-muted">—</span>';
                var starHtml=p.star?'<span style="font-family:\'Noto Sans Malayalam\',sans-serif;">'+x(p.star)+'</span>':'<span class="text-muted">—</span>';
                rowNum++; hasRows=true; total+=vzTotal;
                $b.append('<tr><td class="ps-2">'+rowNum+'</td><td class="small">'+dname+'</td><td class="small">'+pname+'</td>'
                    +'<td class="small">'+x(date)+'</td><td class="small">'+starHtml+'</td>'
                    +'<td class="small">'+vzNames+'</td><td class="text-end small fw-semibold">&#8377;'+vzTotal.toFixed(2)+'</td></tr>');
            });
        });
        if(!hasRows){
            $b.html('<tr><td colspan="7" class="text-center text-muted py-4 small">Select vazhipads to see summary</td></tr>');
            $('#walkin-total,#walkin-grand').text('0'); $('#walkin-submit-section').hide(); return;
        }
        $('#walkin-total,#walkin-grand').text(total.toFixed(2)); $('#walkin-submit-section').show();
    }

    $('#btn-walkin-submit').on('click', function(){
        var date=$('#walkin-date').val();
        if(!date){alert('Please select a booking date.');return;}
        var payload=[], valid=true, msg='';
        persons.forEach(function(p){
            p.deitySelections.forEach(function(ds){
                var checked=Object.entries(ds.vazhipads).filter(function(e){return e[1].checked;}).map(function(e){return{id:e[0],name:e[1].name,price:e[1].price};});
                if(!checked.length) return;
                if(!p.name){valid=false;msg='Please enter a name for all persons.';return;}
                if(!p.star){valid=false;msg='Please select a star for all persons.';return;}
                if(!ds.did){valid=false;msg='Please select a temple for all deity selections.';return;}
                payload.push({devoteeId:ds.did,devoteeName:ds.dname,date:date,vazhipads:checked,persons:[{name:p.name,star:p.star,starEn:p.starEn,phone:p.phone,email:p.email}]});
            });
        });
        if(!payload.length){alert('Please select at least one vazhipad.');return;}
        if(!valid){alert(msg);return;}
        var $f=$('<form method="post">').attr('action',D.submitUrl);
        $f.append($('<input type="hidden">').attr('name',D.csrfName).val(D.csrfHash));
        $f.append($('<input type="hidden" name="booking_data">').val(JSON.stringify(payload)));
        $f.append($('<input type="hidden" name="walkin">').val('1'));
        $('body').append($f); $f.submit();
    });

    function x(s){if(s==null)return'';return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');}

    addPerson();
});
</script>

<?= $this->endSection() ?>
