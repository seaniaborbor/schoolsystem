

<!-- Modal -->
<div class="modal fade" id="createStudentFolderModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="/dashboard/save_student_note" method="post">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white" id="createModalLabel">Add New File</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
              <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                  <li><?= esc($error) ?></li>
                <?php endforeach ?>
              </ul>
            </div>
          <?php endif; ?>

          <div class="mb-3">
            <label for="content" class="form-label">File Content</label>
            <textarea name="fileContent" class="form-control" id="content" rows="4"><?= old('fileContent') ?></textarea>
          </div>

            <input type="hidden" name="fileStudId" value="<?=$student['studentId']?>" class="form-control" id="fileContentCreatedBy">
         

        </div>

        <div class="modal-footer">
         <div class="btn-group">
           <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm btn-primary">Save File</button>
         </div>
        </div>

      </form>
    </div>
  </div>
</div>
