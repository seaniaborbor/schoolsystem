<?php $this->extend('dashboard/partials/layout')?>

<?=$this->section('main')?>
	<div class="container-fluid mt-3">
		<div class="row">
		<div class="col-md-8 pt-2">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<h4 class="text-primary mt-2 mb-4">Edit Testimonial</h4> 
				<a href="/dashboard/testimonials" class="btn btn-outline-primary ms-3 mt-2">
					<i class="fa fa-arrow-left"></i> Back to Testimonials
				</a>
			</div>
			<div class="card border-0">
				<div class="card-body">
					<?php include('partials/forms/edit_testimonial_form.php')?>
				</div>
			</div>
		</div>

		<div class="col-md-4 pt-2">
			<div class="card bg-light p-3 ">
				<div class="card-header bg-primary d-flex justify-content-between text-white">
					<h4 class="text-white">Testimonial Summary</h4>
				</div>
				<div class="card-body bg-white p-2">
					<div class="mb-3 border-bottom">
						<h5>Customer's Name</h5>
						<p><?= $a_testimonial['customer_name']?></p>
					</div>
					<div class="mb-3 border-bottom">
						<h5>Customer's Title</h5>
						<p><?= $a_testimonial['customer_title']?></p>
					</div>
					<div class="mb-3 border-bottom">
						<h5>Customer's Testimoney</h5>
						<p><?= $a_testimonial['customer_testimoney']?></p>
					</div>
					<div class="mb-3 col-md-6 rounded-3 offset-md-3">
						<div class="p-5" 
	        			style="height:200px; 
	        			background-image:url(<?=base_url('uploads/'.$a_testimonial['customer_pic'])?>); 
	        			background-position:top;
	        			background-size: cover;
	        			background-repeat: no-repeat;">
	        			</div>
					</div>
				</div>
			</div>
		</div>

	</div>
	</div>
<?=$this->endSection()?>