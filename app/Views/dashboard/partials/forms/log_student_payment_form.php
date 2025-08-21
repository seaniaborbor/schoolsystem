<!-- Button to Open Modal -->


<!-- Modal -->
<div class="modal fade" id="createPaymentModal" tabindex="-1" aria-labelledby="createPaymentLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <form action="<?= base_url('/dashboard/payments/store') ?>" method="post">
        <?= csrf_field() ?>

        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white" id="createPaymentLabel"><i class="bi bi-cash-coin me-2"></i>Create Payment</h5>
        </div>

        <div class="modal-body">
          <!-- Payment Amount -->
          <div class="mb-3">
            <label for="pmtAmt" class="form-label">Payment Amount</label>
            <input type="number" step="0.01" name="pmtAmt" id="pmtAmt" class="form-control" required>
          </div>

        <input type="hidden" name="pmtStudId" value="<?= esc($student['studentId']) ?>" class="form-control" required>


         <div class="mb-3">
        <label for="pmtReqId" class="form-label">Select Requirement</label>
        <select name="pmtReqId" id="pmtReqId" class="form-select" required>
            <option value="">-- Choose Requirement --</option>
            <?php foreach ($requirements as $req): ?>
            <option value="<?=esc($req['reqId']) ?>">
                <?= esc($req['reqName']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        </div>

        <input type="hidden" name="pmtRecBy" value="<?=session()->get('userData')['id']?>" >

        </div>

        <div class="modal-footer ">
         <div class="btn-group">
           <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-file"> </i> Save Payment</button>
           <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Close</button>
         </div>
        </div>

      </form>

    </div>
  </div>
</div>
