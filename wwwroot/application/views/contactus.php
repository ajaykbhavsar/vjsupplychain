<div class="innercontainer sectionpadding servicedetails contactpage">

    <div class="container">

		<div class="row">

			
			<div class="col-md-12" data-aos="fade-up">
				<p class="text-center">We'd love to hear from you! <br/>
					Whether you have a question, suggestion, or feedback - we're just a message away.<br/>
					Let's connect and make things happen together.</p>
			</div>
	<div class="col-md-12">
		<div class="contactinfobox">
			<ul data-aos="fade-up">
				<li>
					<img src="<? echo site_url('assets/images/marke.svg');?>"/>
					<div>
						<p>Unit 106, 1280 Finch Avenue West, M3J 3K6 North York.</p>
					</div>
				</li>
				<li class="two">
					<img src="<?echo site_url('assets/images/phone-outline-icon.svg')?>"/>
					<div>
						<p>+1 (647)-873-8555</p>
					</div>
				</li>
				<li class="three">
					<img src="<?echo site_url('assets/images/email-icon.svg')?>"/>
					<div>
						<p><a href="mailto:arpan@vjsupplychain.com">arpan@vjsupplychain.com</a></p>
</div>
</li></ul>
</div>
	</div>
				 
			<div class="col-md-6" data-aos="fade-left">

				<h3>Any Question ?  Reach Us</h3>

				 

				<div class="formbox">

						<? echo form_open('Contactus/sendmail','name="contact_form" id="contact_form" enctype="multipart/form-data"');?>

							<?if ($this->session->flashdata('error'))

							{

								echo "<div class='alert alert-danger'>".$this->session->flashdata('error')."</div>";

							}

							if ($this->session->flashdata('message'))

							{

								echo "<div class='alert alert-success'>".$this->session->flashdata('message')."</div>";

							} ?>	

							<ul>

								<li>				

									<div class="form-group">

										<input type="text" placeholder="Name*" name="txtname" maxlength="200" minlength="2" class="form-control required">

										<input type="hidden" name="txtname_V" value="Name">

									</div>	

								</li>

								

								<li>

									<div class="form-group">

										<input type="text" placeholder="Email*" name="txtemail" maxlength="200" minlength="2" class="form-control required email">   

										<input type="hidden" name="txtemail_V" value="Email">

									</div>

								</li>	

								<li class="wd100">				

									<div class="form-group">

										<input type="text" placeholder="Phone No.*" name="txtphone" maxlength="10" minlength="10" class="form-control required number">  

										<input type="hidden" name="txtphone_V" value="Phone">

									</div>

								</li>

								<li class="wd100">			  

									<div class="form-group">

										<textarea class="form-control" placeholder="Message" name="txtmessage" maxlength="500" ></textarea> 

										<input type="hidden" name="txtmessage_V" value="Message">

									</div>	

								</li>	

										<li>				 

									<div class="btnarea">

										<input type="hidden" name="heading_V" value="Contact Details">

										<input type="hidden" name="footer_V" value="TherapyCure All Rights Reserved.">

										<button type="submit" class="btn btndefault btnsubmit  hvr-shutter-out-horizontal">Submit</button>

									</div>

									</li>	

						</ul>

						<?php echo form_close(); ?>

					</div>

			</div>

			<div class="col-md-6" data-aos="fade-right">		
				<div class="googlemap">

				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2881.4047146389694!2d-79.49136732399151!3d43.764457071097034!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b2e1e3fb06e3f%3A0xe9f8ab46e9a1c079!2s1280%20Finch%20Ave%20W%20%23106%2C%20North%20York%2C%20ON%20M3J%203K6%2C%20Canada!5e0!3m2!1sen!2sin!4v1762082603202!5m2!1sen!2sin" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

				</div>

		</div>
 

	</div>

</div></div>



<script>

	jQuery.validator.addMethod("lettersonly", function(value, element)

	{

		return this.optional(element) || /^[a-z ]+$/i.test(value);

	}, "Letters only please");



	$().ready(function()

	{

		$("#contact_form").validate(

		{

			rules:

			{

				txtname:{lettersonly: true},

				//txtfname:{lettersonly: true},

				//txtlname_V:{lettersonly: true}

			}

		});

	});

</script>



<script type="text/javascript">

	$("#document").change(function() 

	{

		var val = $(this).val();

		switch(val.substring(val.lastIndexOf('.') + 1).toLowerCase())

		{

			case 'doc': case 'pdf': case 'docx':

				$("#filemsg").hide();

				break;

			default:

				$(this).val('');

				

				$("#filemsg").show();

				document.getElementById("filemsg").style.color = "red";

				$("#filemsg").html('.doc,.pdf,.docx Only');

				break;

		}

	});

</script>

