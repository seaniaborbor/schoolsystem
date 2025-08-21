<!-- Button to Open Modal -->
 
<!-- Modal -->
<div class="modal fade" id="createPaymentModal" tabindex="-1" aria-labelledby="createPaymentLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <form action="<?= base_url('/dashboard/payments/update/'.$r['pmtId']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="modal-header bg-white">
          <h5 class="modal-title text-primary" id="createPaymentLabel"><i class="bi bi-cash-coin me-2"></i>Create Payment</h5>
        </div>

        <div class="modal-body">
          <div class="alert alert-warning">
            <small class="text-dark">The system will mark you as the one who last updated this receipt behind the hood. Please makesure the transaction is ligit. </small>
          </div>
          <!-- Payment Amount -->
          <div class="mb-3">
            <label for="pmtAmt" class="form-label">Payment Amount</label>
            <input type="number" step="0.01" name="pmtAmt" value="<?= esc($r['pmtAmt']) ?>" id="pmtAmt" class="form-control" required>
          </div>

        <input type="hidden" name="pmtStudId" value="<?= esc($r['studentId']) ?>" class="form-control" required>

        <input type="hidden" name="pmtReqId" value="<?=$r['pmtReqId']?>">

        <input type="hidden" name="pmtRecBy" value="<?=session()->get('userData')['id']?>" >

        </div>

        <div class="modal-footer ">
         <div class="btn-group">
            <button type="submit" class="btn  btn-info"><i class="fa fa-file"> </i> Update Payment</button>
            <button type="button" class="btn  btn-primary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Close</button>
         </div>
        </div>

      </form>

    </div>
  </div>
</div>


