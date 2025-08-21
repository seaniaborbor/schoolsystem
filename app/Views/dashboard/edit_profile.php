<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
<div class="container h-100 mt-5">
		<div class="row">

		<div class="col-md-12">
			<div class="card  shadow-lg">
					<div class="card-header">
						<h4 class="text-primary">Edit <?=$team_data['fullName']?>'s Profile</h4>
					</div>
					<div class="card-body">
						<?php include('partials/forms/edit_profile_form.php')?>
					</div>
				</div>
		</div>

	</div>
</div>
<?=$this->endSection()?>