<?php

require '../../connections/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super'])) {
    die("<div class='p-8 text-center text-red-500 font-bold'>Unauthorized Access.</div>");
}

$stmt = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC");
$complaints = $stmt->fetchAll(PDO::FETCH_OBJ);

$pending_count = 0;
foreach ($complaints as $c) {
    if ($c->status === 'pending') $pending_count++;
}
?>
<div class="fadeIn w-full max-w-6xl mx-auto p-4 md:p-8 pb-20">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-gray-900 leading-tight">Parent Complaints</h1>
            <p class="font-semibold text-gray-500 text-sm md:text-base">Review and resolve issues logged by guardians.</p>
        </div>
        <div class="flex gap-4">
            <div class="bg-amber-50 border border-amber-100 px-4 py-2 rounded-xl flex items-center gap-2">
                <i class="bx bx-time-five text-amber-500 text-xl"></i>
                <span class="font-bold text-amber-700"><?= $pending_count ?> Pending</span>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 px-4 py-2 rounded-xl flex items-center gap-2">
                <i class="bx bx-check-double text-emerald-500 text-xl"></i>
                <span class="font-bold text-emerald-700"><?= count($complaints) - $pending_count ?> Resolved</span>
            </div>
        </div>
    </div>

    <?php if (empty($complaints)): ?>
        <div class="bg-white border border-gray-100 rounded-3xl p-12 text-center shadow-sm">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="bx bx-check-circle text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">All Clear!</h3>
            <p class="text-gray-500 font-medium max-w-sm mx-auto">There are no complaints logged by any parent yet.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
            <?php foreach ($complaints as $c): ?>
                <div class="bg-white rounded-3xl p-6 border <?= $c->status === 'resolved' ? 'border-emerald-100 shadow-[0_4px_20px_rgb(167,243,208,0.2)]' : 'border-amber-100 shadow-[0_4px_20px_rgb(253,230,138,0.2)]' ?> relative flex flex-col h-full group transition-all duration-300 hover:-translate-y-1">
                    
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl <?= $c->status === 'resolved' ? 'bg-emerald-50 text-emerald-500' : 'bg-amber-50 text-amber-500' ?> flex items-center justify-center font-bold shadow-inner shrink-0">
                                <?= strtoupper(substr(htmlspecialchars($c->guardian_name), 0, 1)) ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm leading-tight"><?= htmlspecialchars($c->guardian_name) ?></h4>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest"><?= date('M j, Y • h:i A', strtotime($c->created_at)) ?></p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-lg <?= $c->status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' ?>">
                            <?= $c->status ?>
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mb-2 leading-tight"><?= htmlspecialchars($c->subject) ?></h3>
                    
                    <div class="text-sm font-medium text-gray-600 mb-6 bg-gray-50/80 p-4 rounded-2xl flex-grow overflow-y-auto max-h-48 custom-scrollbar border border-gray-100/50">
                        <?= nl2br(htmlspecialchars($c->message)) ?>
                    </div>

                    <?php if ($c->status === 'pending'): ?>
                        <button onclick="openReplyModal(<?= $c->id ?>, '<?= addslashes(htmlspecialchars($c->guardian_name)) ?>')" class="mt-auto w-full bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white font-bold py-3 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 group-hover:shadow-indigo-200">
                            <i class="bx bx-reply"></i> Resolve & Reply
                        </button>
                    <?php else: ?>
                        <div class="mt-auto bg-emerald-50/50 border border-emerald-100 p-4 rounded-xl">
                            <p class="text-[10px] items-center flex gap-1 font-bold text-emerald-500 uppercase tracking-widest mb-1.5">
                                <i class="bx bx-check-circle text-sm"></i> Your Response
                            </p>
                            <p class="text-sm font-medium text-emerald-900"><?= nl2br(htmlspecialchars($c->admin_reply)) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Reply Modal -->
<div id="replyModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[999] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl scale-100 transform transition-all">
        <div class="px-6 py-4 flex items-center justify-between border-b border-gray-100 bg-gray-50/50">
            <h3 class="font-semibold text-gray-800 text-lg">Resolve Complaint</h3>
            <button onclick="document.getElementById('replyModal').classList.add('hidden')" class="w-8 h-8 rounded-full hover:bg-gray-200 flex items-center justify-center text-gray-500 transition cursor-pointer"><i class="bx bx-x text-xl"></i></button>
        </div>
        <form id="replyForm" class="p-6 space-y-4">
            <input type="hidden" name="complaint_id" id="reply_complaint_id">
            <div>
                <label class="block text-xs font-bold text-gray-600 uppercase tracking-widest mb-2" id="reply_to_name">Reply to Parent</label>
                <textarea name="admin_reply" required rows="4" placeholder="Type your resolution or response here..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-gray-800 outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 transition-all resize-none"></textarea>
            </div>
            <div class="pt-4">
                <button type="submit" id="btnSubmitReply" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-emerald-200 transition-all flex items-center justify-center gap-2">
                    <i class="bx bx-check-double text-lg"></i> Mark as Resolved
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openReplyModal(id, name) {
    $('#reply_complaint_id').val(id);
    $('#reply_to_name').text('Reply to ' + name);
    $('#replyModal').removeClass('hidden');
}

$('#replyForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $('#btnSubmitReply');
    const originalHtml = btn.html();
    btn.html('<i class="bx bx-loader-alt bx-spin text-lg"></i> Processing...').prop('disabled', true);

    $.post('auth/complaints_api.php?action=resolve', $(this).serialize(), function(res) {
        if (res.status === 'success') {
            $('#replyModal').addClass('hidden');
            window.showToast(res.message, 'success');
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
