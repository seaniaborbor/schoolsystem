<div class="whole-wrap">
	<div class="container box_1170">
		<div class="section-top-border">

			<div class="row mt-3">
				<?php if(isset($administrative_staff)) : ?>
					<?php foreach($administrative_staff as $adminstaff) :?>
						<div class="col-md-4 mt-2">
							<div class="card" style="width: 18rem;">
							  <img src="<?=base_url('public_assets/img/staff/'.$adminstaff['profileImg'])?>" class="card-img-top" alt="...">
							  <div class="card-body ">
							    <h5 class="card-title"><?=$adminstaff['fullName']?></h5>
							    <p class="card-text  text-dark"><?=$adminstaff['position']?></p>
							    <p class="card-text text-dark"><?=$adminstaff['qualification']?></p>
							    <p class="card-text"><?=$adminstaff['profileSummary']?></p>
							  </div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>