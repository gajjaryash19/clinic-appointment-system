        </main>
    </div>
</div>

<!-- Reusable Delete Confirmation Modal -->
<div class="modal-overlay" id="confirmModal" aria-hidden="true">
    <div class="modal modal-sm" role="dialog" aria-modal="true" aria-labelledby="confirmModalTitle">
        <div class="modal-header">
            <h2 id="confirmModalTitle">Confirm Action</h2>
            <button type="button" class="modal-close" data-close-modal="confirmModal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
            <p id="confirmModalMessage">Are you sure you want to proceed?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-close-modal="confirmModal">Cancel</button>
            <form method="POST" id="confirmModalForm" class="inline-form">
                <input type="hidden" name="action" id="confirmModalAction" value="">
                <input type="hidden" name="id" id="confirmModalId" value="">
                <button type="submit" class="btn btn-danger" id="confirmModalSubmit">Confirm</button>
            </form>
        </div>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
