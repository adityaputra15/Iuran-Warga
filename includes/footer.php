<?php
// includes/footer.php
?>
    </div><!-- /pageContent -->
</div><!-- /mainContent -->

<!-- Modal -->
<div id="modalOverlay" onclick="if(event.target===this)closeModal()">
    <div id="modalBox"></div>
</div>

<!-- Toast -->
<div id="toastContainer"></div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="assets/js/app.js"></script>
<?php if ($flash): ?>
<script>showToast('<?= e(addslashes($flash['msg'])) ?>', '<?= $flash['type'] ?>');</script>
<?php endif; ?>
</body>
</html>