<?php

require '../../connections/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guardian') {
    die("<div class='p-8 text-center text-red-500 font-bold'>Unauthorized Access.</div>");
}

$guardian_id = $_SESSION['user_id'];

// Fetch Guardian's Complaints
$stmt = $conn->prepare("SELECT * FROM complaints WHERE guardian_id = ? ORDER BY created_at DESC");
$stmt->execute([$guardian_id]);
$complaints = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<div class="fadeIn w-full max-w-5xl mx-auto p-4 md:p-8 pb-20">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-gray-900 leading-tight">My Complaints</h1>
            <p class="font-semibold text-gray-500 text-sm md:text-base">Log your issues and track admin responses.</p>
        </div>
        <button onclick="document.getElementById('newComplaintModal').classList.remove('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
            <i class="bx bx-plus"></i> New Complaint
        </button>
    </div>

    <?php if (empty($complaints)): ?>
        <div class="bg-white border border-gray-100 rounded-3xl p-12 text-center shadow-sm">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="bx 
bx-message-bubble-x text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">No Complaints Logged</h3>
            <p class="text-gray-500 font-medium max-w-sm mx-auto">You have not raised any concerns yet.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 gap-4">
            <?php foreach ($complaints as $c): ?>
                <div class="bg-white rounded-2xl p-6 border <?= $c->status === 'resolved' ? 'border-emerald-100' : 'border-amber-100' ?> shadow-sm relative overflow-hidden">
                    <?php if ($c->status === 'resolved'): ?>
                        <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500"></div>
                    <?php else: ?>
                        <div class="absolute top-0 left-0 w-1 h-full bg-amber-500"></div>
                    <?php endif; ?>
                    
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($c->subject) ?></h3>
                        <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 rounded <?= $c->status === 'resolved' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' ?>">
                            <?= $c->status ?>
                        </span>
                    </div>
                    
                    <div class="text-sm font-medium text-gray-600 mb-4 bg-gray-50 p-4 rounded-xl">
                        <?= nl2br(htmlspecialchars($c->message)) ?>
                    </div>
                    
                    <?php if ($c->status === 'resolved' && !empty($c->admin_reply)): ?>
                        <div class="mt-4 bg-indigo-50/50 border border-indigo-100 p-4 rounded-xl">
                            <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest mb-1"><i class="bx bx-reply"></i> Admin Response</p>
                            <p class="text-sm font-medium text-indigo-900"><?= nl2br(htmlspecialchars($c->admin_reply)) ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-4">
                        Logged on <?= date('M j, Y, h:i A', strtotime($c->created_at)) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<!-- New Complaint Modal -->
<div id="newComplaintModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[999] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl scale-100 transform transition-all">
        <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100 bg-gray-50/50">
            <h3 class="font-semibold text-gray-800 text-lg">Lodge a Complaint</h3>
            <button onclick="document.getElementById('newComplaintModal').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-gray-200 flex items-center justify-center text-gray-500 transition"><i class="bx bx-x text-xl"></i></button>
        </div>
        <form id="complaintForm" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-2">Subject</label>
                <input type="text" name="subject" required placeholder="e.g. Issue with Bus Service" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-gray-800 outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 transition-all">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-2">Message</label>
                <textarea name="message" required rows="4" placeholder="Describe your concern in detail..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-gray-800 outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 transition-all resize-none"></textarea>
            </div>
            <div class="pt-4">
                <button type="submit" id="btnSubmitComplaint" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-indigo-200 transition-all flex items-center justify-center gap-2">
                    <i class="bx bx-send text-lg"></i> Submit Complaint
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$('#complaintForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $('#btnSubmitComplaint');
    const originalHtml = btn.html();
    btn.html('<i class="bx bx-loader-alt bx-spin text-lg"></i> Submitting...').prop('disabled', true);

    $.post('auth/complaints_api.php?action=submit', $(this).serialize(), function(res) {
        if (res.status === 'success') {
            document.getElementById('newComplaintModal').classList.add('hidden');
            window.showToast(res.message, 'success');
            // Reload page content correctly
            const url = "pages/complaints.php";
            $("#mainContent").hide().load(url, function() {
                $(this).fadeIn(150);
            });
        } else {
            window.showToast(res.message, 'error');
            btn.html(originalHtml).prop('disabled', false);
        }
    }).fail(function() {
        window.showToast('Network error occurred.', 'error');
        btn.html(originalHtml).prop('disabled', false);
    });
});
</script>
