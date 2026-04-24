<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'resident') {
    header("Location: login.html");
    exit();
}
$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Dashboard - BaryoConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #F1F5F9; min-height: 100vh; }
        
        .navbar-custom { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.04); padding: 12px 0; }
        .navbar-brand { font-weight: 700; color: #065F46 !important; font-size: 1.3rem; text-decoration: none; }
        .status-badge { background: #D1FAE5; color: #065F46; padding: 6px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
        .status-badge:hover { background: #A7F3D0; }
        .btn-outline-secondary { border-color: #E2E8F0; color: #64748B; border-radius: 50px; padding: 8px 18px; font-weight: 500; font-size: 0.85rem; }
        
        .welcome-banner { background: linear-gradient(135deg, #065F46, #0F172A); border-radius: 20px; padding: 30px 32px; color: white; margin-bottom: 24px; position: relative; overflow: hidden; }
        .welcome-banner::after { content: ''; position: absolute; top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(245,166,35,0.1); border-radius: 50%; }
        .welcome-banner h2 { font-weight: 700; position: relative; z-index: 1; }
        
        .stat-card { background: white; border-radius: 16px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid #F1F5F9; text-align: center; transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .stat-card h3 { font-weight: 700; font-size: 1.6rem; margin: 0; color: #0F172A; }
        
        .service-card { background: white; border-radius: 16px; padding: 24px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid #F1F5F9; transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; text-align: center; }
        .service-card:hover:not(.locked) { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.06); border-color: rgba(6,95,70,0.15); cursor: pointer; }
        .service-card.locked { opacity: 0.5; cursor: not-allowed; filter: grayscale(30%); }
        .service-icon { width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, #065F46, #0F172A); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.5rem; color: white; }
        .service-card.locked .service-icon { background: #94A3B8; }
        .btn-request { margin-top: auto; background: white; border: 1.5px solid #065F46; color: #065F46; border-radius: 50px; padding: 8px 16px; font-weight: 500; font-size: 0.82rem; transition: all 0.25s ease; }
        .service-card:not(.locked) .btn-request:hover { background: #065F46; color: white; }
        .service-card.locked .btn-request { border-color: #CBD5E1; color: #94A3B8; cursor: not-allowed; }
        
        .page-dot { width: 8px; height: 8px; border-radius: 50%; background: #CBD5E1; border: none; padding: 0; cursor: pointer; transition: all 0.3s ease; }
        .page-dot.active { background: #065F46; width: 24px; border-radius: 12px; }
        
        .request-item { background: white; border-radius: 14px; padding: 16px 20px; border: 1px solid #F1F5F9; border-left: 4px solid #E2E8F0; margin-bottom: 10px; transition: all 0.2s ease; }
        .request-item:hover { border-left-color: #065F46; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
        
        .status-pill { padding: 5px 12px; border-radius: 50px; font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; white-space: nowrap; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-processing { background: #DBEAFE; color: #1E40AF; }
        .status-approved { background: #D1FAE5; color: #065F46; }
        .status-completed { background: #E2E8F0; color: #475569; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        
        .modal-backdrop-custom { position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 9998; display: none; backdrop-filter: blur(4px); }
        .modal-custom { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 24px; z-index: 9999; display: none; max-width: 620px; width: 90%; max-height: 85vh; overflow: auto; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: modalIn 0.25s ease; }
        @keyframes modalIn { from { opacity: 0; transform: translate(-50%, -45%); } to { opacity: 1; transform: translate(-50%, -50%); } }
        .modal-custom.show, .modal-backdrop-custom.show { display: block; }
        .modal-header-custom { padding: 22px 26px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; }
        .modal-body-custom { padding: 26px; }
        .modal-footer-custom { padding: 18px 26px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 10px; }
        
        .toast { background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); border: none; }
        .loading-overlay { position: fixed; inset: 0; background: rgba(255,255,255,0.9); z-index: 10000; display: none; justify-content: center; align-items: center; backdrop-filter: blur(5px); }
        .loading-overlay.show { display: flex; }
        .required-field::after { content: " *"; color: #EF4444; }
        
        @media (max-width: 768px) { .welcome-banner { padding: 20px; } }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-building me-2"></i>BaryoConnect</a>
            <div class="d-flex align-items-center gap-3">
                <span class="status-badge" onclick="openProfileModal()" title="Update your information">
                    <i class="bi bi-patch-check-fill me-1"></i>Verified Resident
                </span>
                <div class="dropdown">
                    <button class="btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($user_name); ?></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="openProfileModal()"><i class="bi bi-person-vcard me-2"></i>My Information</a></li>
                        <li><a class="dropdown-item" href="#" onclick="showToast('Settings','Coming soon!')"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../php/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8"><h2><i class="bi bi-hand-wave me-2"></i>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h2><p class="opacity-75">Request barangay documents online—all in one place.</p></div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0"><span class="badge bg-light text-dark py-2 px-3 rounded-pill"><i class="bi bi-calendar3 me-1"></i><span id="currentDate"></span></span></div>
            </div>
        </div>

        <div class="alert d-flex align-items-center justify-content-between mb-3 rounded-3" id="profileReminder" style="background:#FEF3C7; border:1px solid #FDE68A; display:none;">
            <div><i class="bi bi-exclamation-triangle me-2 text-warning"></i><strong>Complete your profile</strong> to unlock document requests.</div>
            <button class="btn btn-sm btn-warning rounded-pill" onclick="openProfileModal()"><i class="bi bi-pencil me-1"></i>Fill Info</button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3"><div class="stat-card"><i class="bi bi-file-text text-primary fs-4 d-block mb-2"></i><h3 id="statTotal">0</h3><small class="text-muted">Total Requests</small></div></div>
            <div class="col-6 col-md-3"><div class="stat-card"><i class="bi bi-hourglass-split text-warning fs-4 d-block mb-2"></i><h3 id="statPending" class="text-warning">0</h3><small class="text-muted">Pending</small></div></div>
            <div class="col-6 col-md-3"><div class="stat-card"><i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i><h3 id="statApproved" class="text-success">0</h3><small class="text-muted">Approved</small></div></div>
            <div class="col-6 col-md-3"><div class="stat-card"><i class="bi bi-box-seam text-info fs-4 d-block mb-2"></i><h3 id="statCompleted" class="text-info">0</h3><small class="text-muted">Completed</small></div></div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0" style="color:#0F172A;"><i class="bi bi-file-earmark-text me-2" style="color:#065F46;"></i>Barangay Services</h5>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary rounded-pill" id="prevPage" onclick="changePage(-1)"><i class="bi bi-chevron-left"></i></button>
                <small class="text-muted"><span id="currentPageDisplay">1</span>/<span id="totalPagesDisplay">3</span></small>
                <button class="btn btn-sm btn-outline-secondary rounded-pill" id="nextPage" onclick="changePage(1)"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
        <div class="row g-3" id="servicesContainer"></div>
        <div class="d-flex justify-content-center gap-2 mt-3" id="pageDots"></div>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color:#0F172A;"><i class="bi bi-clock-history me-2" style="color:#065F46;"></i>My Requests</h5>
                <button class="btn btn-sm btn-outline-secondary rounded-pill" onclick="loadMyRequests()"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
            </div>
            <div id="myRequestsList"><div class="text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-success me-2"></div>Loading...</div></div>
        </div>
    </div>

    <!-- Request Modal -->
    <div class="modal-backdrop-custom" id="modalBackdrop" onclick="closeModal()"></div>
    <div class="modal-custom" id="requestModal">
        <div class="modal-header-custom"><h5 class="fw-bold" style="color:#0F172A;" id="modalTitle">Request Document</h5><button class="btn-close" onclick="closeModal()"></button></div>
        <div class="modal-body-custom">
            <div class="text-center mb-3"><div style="width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,#065F46,#0F172A);display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:white;margin:0 auto;" id="modalIcon"><i class="bi bi-file-text"></i></div></div>
            <p class="text-center fw-semibold" id="modalDocName"></p>
            <div class="mb-3"><label class="form-label small fw-semibold">Purpose / Reason <span class="text-danger">*</span></label><textarea class="form-control rounded-3" id="requestPurpose" rows="3" placeholder="Please describe why you need this document..."></textarea></div>
        </div>
        <div class="modal-footer-custom"><button class="btn btn-outline-secondary rounded-pill" onclick="closeModal()">Cancel</button><button class="btn btn-success rounded-pill" id="submitRequestBtn" onclick="submitRequest()"><i class="bi bi-send me-1"></i>Submit Request</button></div>
    </div>

    <!-- Profile Modal -->
    <div class="modal-backdrop-custom" id="profileModalBackdrop" onclick="closeProfileModal()"></div>
    <div class="modal-custom" id="profileModal">
        <div class="modal-header-custom"><h5 class="fw-bold" style="color:#0F172A;"><i class="bi bi-person-vcard me-2" style="color:#065F46;"></i>My Information</h5><button class="btn-close" onclick="closeProfileModal()"></button></div>
        <div class="modal-body-custom">
            <div class="alert alert-warning border-0 rounded-3 small mb-3"><i class="bi bi-info-circle me-1"></i> All fields are required to unlock document requests.</div>
            <form id="profileForm" onsubmit="saveProfile(event)">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Full Name</label><input type="text" class="form-control rounded-3" id="pFullName" readonly style="background:#F8FAFC;"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Birthdate</label><input type="date" class="form-control rounded-3" id="pBirthdate" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Birthplace</label><input type="text" class="form-control rounded-3" id="pBirthplace" placeholder="City, Province" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Civil Status</label><select class="form-select rounded-3" id="pCivilStatus" required><option value="">Select...</option><option value="single">Single</option><option value="married">Married</option><option value="widowed">Widowed</option><option value="separated">Separated</option><option value="divorced">Divorced</option></select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Gender</label><select class="form-select rounded-3" id="pGender" required><option value="">Select...</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Occupation</label><input type="text" class="form-control rounded-3" id="pOccupation" placeholder="Your occupation" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold required-field">Years Residing</label><input type="number" class="form-control rounded-3" id="pYearsResiding" placeholder="How many years?" min="1" required></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">TIN (Optional)</label><input type="text" class="form-control rounded-3" id="pTIN" placeholder="Tax Identification Number"></div>
                    <div class="col-12"><button type="submit" class="btn btn-success rounded-pill w-100"><i class="bi bi-check-lg me-1"></i>Save Information & Unlock Services</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="loading-overlay" id="loadingOverlay"><div class="text-center"><div class="spinner-border text-success" style="width:3rem;height:3rem;"></div><p class="mt-3 text-muted">Processing...</p></div></div>
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:10000;"><div id="liveToast" class="toast"><div class="toast-header"><i class="bi me-2" id="toastIcon"></i><strong class="me-auto" id="toastTitle"></strong><button class="btn-close" data-bs-dismiss="toast"></button></div><div class="toast-body" id="toastMessage"></div></div></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_BASE = '/BaryoConnect/user/api/';
        let toast, currentDocType = '', currentDocName = '', profileComplete = false;
        
        const SERVICES = [
            { type: 'barangay_clearance', icon: 'bi-file-earmark-check', title: 'Barangay Clearance', desc: 'Employment, business permits, and licensing.' },
            { type: 'certificate_indigency', icon: 'bi-file-medical', title: 'Certificate of Indigency', desc: 'Medical assistance, scholarships, financial aid.' },
            { type: 'certificate_residency', icon: 'bi-house-heart', title: 'Certificate of Residency', desc: 'Proof of residence within the barangay.' },
            { type: 'barangay_id', icon: 'bi-person-badge', title: 'Barangay ID', desc: 'Official barangay identification card.' },
            { type: 'solo_parent', icon: 'bi-person-heart', title: 'Solo Parent Certification', desc: 'For solo parent benefits and privileges.' },
            { type: 'senior_citizen', icon: 'bi-person-raised-hand', title: 'Senior Citizen Certification', desc: 'For senior citizen discounts and benefits.' },
            { type: 'pwd_certification', icon: 'bi-person-wheelchair', title: 'PWD Certification', desc: 'For PWD benefits and privileges.' },
            { type: 'protection_order', icon: 'bi-shield-shaded', title: 'Barangay Protection Order', desc: 'For VAWC cases and protection.' }
        ];

        const itemsPerPage = 3, totalPages = Math.ceil(SERVICES.length / itemsPerPage);
        let currentPage = 1;

        document.addEventListener('DOMContentLoaded', () => {
            toast = new bootstrap.Toast(document.getElementById('liveToast'));
            document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });
            checkProfileStatus();
            loadMyRequests();
        });

        function checkProfileStatus() {
            fetch(API_BASE + 'get_my_profile.php').then(r=>r.json()).then(d=>{
                profileComplete = d.is_complete;
                document.getElementById('profileReminder').style.display = profileComplete ? 'none' : 'flex';
                renderServices();
            });
        }

        function renderServices() {
            const start = (currentPage-1)*itemsPerPage, end = start+itemsPerPage, pageServices = SERVICES.slice(start,end);
            document.getElementById('servicesContainer').innerHTML = pageServices.map(s => `
                <div class="col-md-4">
                    <div class="service-card ${!profileComplete ? 'locked' : ''}" onclick="${profileComplete ? `openRequestModal('${s.type}','${s.title}','${s.icon}')` : 'showToast(\'Profile Required\',\'Please complete your profile information first.\',\'error\')'}">
                        <div class="service-icon"><i class="bi ${s.icon}"></i></div>
                        <h5>${s.title}</h5><p>${s.desc}</p>
                        <button class="btn-request mt-3" ${!profileComplete ? 'disabled' : ''}>
                            <i class="bi ${profileComplete ? 'bi-plus-circle' : 'bi-lock'} me-1"></i>
                            ${profileComplete ? 'Request' : 'Complete Profile to Request'}
                        </button>
                    </div>
                </div>
            `).join('');
            document.getElementById('prevPage').disabled = currentPage === 1;
            document.getElementById('nextPage').disabled = currentPage === totalPages;
            document.getElementById('currentPageDisplay').textContent = currentPage;
            document.getElementById('totalPagesDisplay').textContent = totalPages;
            let dots = '';
            for(let i=1;i<=totalPages;i++) dots += `<button class="page-dot ${i===currentPage?'active':''}" onclick="goToPage(${i})"></button>`;
            document.getElementById('pageDots').innerHTML = dots;
        }

        function changePage(d) { const np = currentPage+d; if(np>=1 && np<=totalPages){ currentPage=np; renderServices(); } }
        function goToPage(p) { currentPage=p; renderServices(); }

        function openRequestModal(type, name, icon) {
            currentDocType = type; currentDocName = name;
            document.getElementById('modalTitle').textContent = 'Request ' + name;
            document.getElementById('modalDocName').textContent = name;
            document.getElementById('modalIcon').innerHTML = `<i class="bi ${icon}"></i>`;
            document.getElementById('requestPurpose').value = '';
            document.getElementById('modalBackdrop').classList.add('show');
            document.getElementById('requestModal').classList.add('show');
        }
        function closeModal() { document.getElementById('modalBackdrop').classList.remove('show'); document.getElementById('requestModal').classList.remove('show'); }
        function submitRequest() {
            const purpose = document.getElementById('requestPurpose').value.trim();
            if(!purpose) { showToast('Required','Please enter a purpose.','error'); return; }
            closeModal();
            document.getElementById('loadingOverlay').classList.add('show');
            
            // DAPAT GANITO ANG BODY:
            fetch(API_BASE + 'submit_request.php', { 
                method:'POST', 
                headers:{'Content-Type':'application/x-www-form-urlencoded'}, 
                body:`document_type=${currentDocType}&purpose=${encodeURIComponent(purpose)}` 
            })
            .then(r=>r.json()).then(d=>{
                document.getElementById('loadingOverlay').classList.remove('show');
                if(d.success) { showToast('Success',`${currentDocName} requested!`,'success'); loadMyRequests(); }
                else showToast('Error',d.message||'Failed','error');
            }).catch(()=>{ document.getElementById('loadingOverlay').classList.remove('show'); showToast('Error','Network error','error'); });
        }

        function openProfileModal() {
            fetch(API_BASE + 'get_my_profile.php').then(r=>r.json()).then(d=>{
                if(d.success) {
                    document.getElementById('pFullName').value = d.user?.full_name || '';
                    if(d.details) {
                        document.getElementById('pBirthdate').value = d.details.birthdate || '';
                        document.getElementById('pBirthplace').value = d.details.birthplace || '';
                        document.getElementById('pCivilStatus').value = d.details.civil_status || '';
                        document.getElementById('pGender').value = d.details.gender || '';
                        document.getElementById('pOccupation').value = d.details.occupation || '';
                        document.getElementById('pTIN').value = d.details.tin || '';
                        document.getElementById('pYearsResiding').value = d.details.years_residing || '';
                    }
                }
            });
            document.getElementById('profileModalBackdrop').classList.add('show');
            document.getElementById('profileModal').classList.add('show');
        }
        function closeProfileModal() { document.getElementById('profileModalBackdrop').classList.remove('show'); document.getElementById('profileModal').classList.remove('show'); }
        function saveProfile(e) {
            e.preventDefault();
            const data = new URLSearchParams();
            data.append('birthdate', document.getElementById('pBirthdate').value);
            data.append('birthplace', document.getElementById('pBirthplace').value);
            data.append('civil_status', document.getElementById('pCivilStatus').value);
            data.append('gender', document.getElementById('pGender').value);
            data.append('occupation', document.getElementById('pOccupation').value);
            data.append('tin', document.getElementById('pTIN').value);
            data.append('years_residing', document.getElementById('pYearsResiding').value);
            fetch(API_BASE + 'save_profile.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: data.toString() })
                .then(r=>r.json()).then(d=>{
                    if(d.success) { showToast('Success','Profile saved! Services unlocked.','success'); closeProfileModal(); checkProfileStatus(); }
                    else showToast('Error',d.message,'error');
                });
        }

        function loadMyRequests() {
            fetch(API_BASE + 'get_my_requests.php').then(r=>r.json()).then(d=>{
                if(d.success) {
                    document.getElementById('statTotal').textContent = d.stats.total;
                    document.getElementById('statPending').textContent = d.stats.pending;
                    document.getElementById('statApproved').textContent = d.stats.approved;
                    document.getElementById('statCompleted').textContent = d.stats.completed;
                    const list = document.getElementById('myRequestsList');
                    if(!d.requests.length) { 
                        list.innerHTML = '<div class="text-center text-muted py-4"><i class="bi bi-inbox fs-3"></i><p class="mt-2">No requests yet.</p><small>Complete your profile and click a service above to get started.</small></div>'; 
                        return; 
                    }
                    const docNames = {  barangay_clearance:'Barangay Clearance', 
                                        certificate_indigency:'Certificate of Indigency', 
                                        certificate_residency:'Certificate of Residency', 
                                        barangay_id:'Barangay ID', solo_parent:'Solo Parent Certification', 
                                        senior_citizen:'Senior Citizen Certification', 
                                        pwd_certification:'PWD Certification', 
                                        protection_order:'Barangay Protection Order'
                                     };
                    list.innerHTML = d.requests.map(r => {
                        const dt = new Date(r.created_at);
                        const statusLabel = r.status.charAt(0).toUpperCase() + r.status.slice(1);
                        let statusIcon = 'bi-clock';
                        if(r.status === 'processing') statusIcon = 'bi-arrow-repeat';
                        if(r.status === 'approved') statusIcon = 'bi-check-circle';
                        if(r.status === 'completed') statusIcon = 'bi-check2-all';
                        if(r.status === 'rejected') statusIcon = 'bi-x-circle';
                        return `
                        <div class="request-item">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <strong style="color:#0F172A;">
                                        <i class="bi bi-file-earmark-text me-2" style="color:#065F46;"></i>${docNames[r.document_type] || r.document_type}
                                    </strong>
                                    <br><small class="text-muted ms-4">${r.purpose || 'No purpose specified'}</small>
                                </div>
                                <div class="text-end">
                                    <span class="status-pill status-${r.status}"><i class="bi ${statusIcon} me-1"></i>${statusLabel}</span>
                                    <br><small class="text-muted">${dt.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'})} • ${dt.toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit'})}</small>
                                </div>
                            </div>
                        </div>`;
                    }).join('');
                }
            }).catch(()=>{ document.getElementById('myRequestsList').innerHTML = '<div class="text-center text-muted py-4"><i class="bi bi-exclamation-triangle fs-3"></i><p class="mt-2">Failed to load requests.</p></div>'; });
        }

        function showToast(t,m,type='success') {
            document.getElementById('toastIcon').className = `bi bi-${type==='success'?'check-circle-fill text-success':'exclamation-triangle-fill text-danger'} me-2`;
            document.getElementById('toastTitle').textContent = t;
            document.getElementById('toastMessage').textContent = m;
            toast.show();
        }
    </script>
</body>
</html>