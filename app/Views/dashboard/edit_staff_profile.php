<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
	<div class="container-fluid mt-5">
		<div class="row justify-content-between d-flex">

		<div class="col-md-8 pt-2">
			<div class="card">
				<div class="card  ">
				<div class="card-body">
					<h4 class="text-primary">Edit the profile of staff <?=$staff_data['fullName']?></h4>
					<?php include('partials/forms/edit_staff_member_form.php');?>
				</div>
			</div>
			</div>
		</div>

		<div class="col-md-4 pt-2">
			<div class="card">
					<div class="card-body">
						<div class="row">
						<h5 class="text-primary">Profile of <?=$staff_data['fullName']?></h5>
						<div class="col-md-12">
							<img src="<?=base_url('public_assets/img/staff/'.$staff_data['profileImg'])?>" class="img-fluid w-100 rounded shadow-small ">
						</div>
					</div>
					<table class="table ">
						<tr>
							<td>Full Name</td>
							<td><?=$staff_data['fullName']?></td>
						</tr>
						<tr>
							<td>Position</td>
							<td><?=$staff_data['position']?></td>
						</tr>
						<tr>
							<td>Qualification</td>
							<td><?=$staff_data['qualification']?></td>
						</tr>
						<tr>
							<td>Pos Category</td>
							<td><?=$staff_data['posCategory']?></td>
						</tr>
						<tr>
							<td>Email</td>
							<td><?=$staff_data['email']?></td>
						</tr>
						<tr>
							<td>Profile Last Edited Date</td>
							<td><?=$staff_data['createdAt']?></td>
						</tr>
					</table>
				</div>
				<div class="card-footer">
					<a href="/dashboard/delete/staff/<?=$staff_data['id']?>" class="btn btn-danger"> <i class="fa fa-trash"></i> Delete Staff</a>
				</div>
			</div>
		</div>

	</div>
	</div>
<?=$this->endSection()?>