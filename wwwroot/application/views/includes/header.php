<header>

            <div class="topbox">

                <div class="container">

                    <div class="row">

                        <div class="col-md-12">  

                            <div class="topboxcnt">

                                <ul>

                                    

                                    <li> 
                                        <a class="phone" href="tel:+1 (647)-760-7739"><img src="<?php echo site_url('assets/images/email.svg')?>"/> +1 (647)-760-7739</a>
</li>

                                    <li>
                                    <a class="email" href="mailto:arpan@vjsupplychain.com"><img src="<?php echo site_url('assets/images/phone.svg')?>"/>arpan@vjsupplychain.com</a>
                                    </li>                                    

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="headermain">               

                <div class="container">

                    <div class="row">

                        <div class="col-xl-4 col-lg-12 col-md-12">

                            <div class="logo">

                                <a href="<? echo site_url();?>"><img src="<?php echo site_url('assets/images/logo.png')?>"/></a>

                            </div>

                        </div>

                        <div class="col-xl-8 col-lg-12 col-md-12">

                            <div class="navigationmain">

                                <div class="navileft">

                                    <nav class="navbar navbar-expand-md">                                             

                                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">

                                                <span class="navbar-toggler-icon"><img src="<?php echo site_url('assets/images/menu.png')?>"/></span>

                                            </button>

                                            <div class="collapse navbar-collapse" id="navbarCollapse">

                                                <ul class="navbar-nav me-auto mb-2 mb-md-0">

                                                    <li class="nav-item">

                                                        <a <? if($websitepagename=='' || $websitepagename=='index'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('');?>">Home</a>

                                                    </li>

                                                    <li class="nav-item">

                                                        <a <? if(  $websitepagename=='aboutus'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('AboutUs');?>">About Us</a>

                                                    </li>

                                                    <li class="nav-item">

                                                        <a <? if(  $websitepagename=='services'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('Services');?>">Services </a>

                                                    </li>

                                                    <li class="nav-item">

                                                        <a <? if(  $websitepagename=='whyus'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('whyus');?>">Why Us?</a>

                                                    </li>
                                                    <!-- <li class="nav-item">

                                                        <a <? if(  $websitepagename=='carriers'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('carriers');?>">Carriers</a>

                                                    </li> -->

                                                    <!-- <li class="nav-item">

                                                        <a <? if(  $websitepagename=='healthtips'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('carriers');?>">Health Tips</a>

                                                    </li> -->

                                                    <li class="nav-item">

                                                        <a <? if(  $websitepagename=='contactus'){?> class="nav-link active" <?} else {?> class="nav-link"  <? }?> aria-current="page" href="<?echo site_url('Contactus');?>">Contact Us</a>

                                                    </li>

                                                </ul>

                                            </div>                               

                                    </nav> 

                                </div>

                                <!-- <div class="naviright">

                                    <a href="#" class="btnlogin">Login/Sign Up</a>

                                </div> -->

                            </div>

                        </div>

                    </div>               

                </div>

            </div>

        </header>

