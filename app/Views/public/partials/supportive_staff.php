<div class="whole-wrap">
	<div class="container box_1170">
		<div class="section-top-border">
			<div class="row mt-3">
				<?php if(isset($supportive_staff)) : ?>
					<?php foreach($supportive_staff as $supportStv) :?>
						<div class="col-md-4 mt-2">
							<div class="card" style="width: 18rem;">
							  <img src="<?=base_url('public_assets/img/staff/'.$supportStv['profileImg'])?>" class="card-img-top" alt="...">
							  <div class="card-body ">
							    <h5 class="card-title"><?=$supportStv['fullName']?></h5>
							    <p class="card-text  text-dark"><?=$supportStv['position']?></p>
							    <p class="card-text text-dark"><?=$supportStv['qualification']?></p>
							    <p class="card-text"><?=$supportStv['profileSummary']?></p>
							  </div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>