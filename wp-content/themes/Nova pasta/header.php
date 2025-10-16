<!DOCTYPE html>
<html>
	<head>
		<?php wp_head();?>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
		<body <?php body_class();?>>
			<div id="main">
				<div id="header">
					<div id="barra_topo">
						<div class="container clearfix">
							<div class="row clearfix">
								<div class="col-md-12">								
									<?php get_search_form();?>
								</div>
							</div>
						</div>
					</div>
					<div id="barra">
						<div class="container clearfix">
							<div class="row clearfix">
								<div class="col-md-12"></div>
							</div>
						</div>				
					</div>
					<?php include 'header_menu.php' ?>
				</div>