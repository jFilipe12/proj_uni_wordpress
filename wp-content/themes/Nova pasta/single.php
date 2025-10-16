<?php get_header();?>
<?php include 'menu-uni.php' ?>
<div id="body" class="container clearfix">	
	<div class="row clearfix">
		<?php include 'networks.php'?>
		<div id="carousel" class="container clearfix d-none d-md-block">
			<div class="row clearfix">
				<div class="col-md-12">
					<?php echo do_shortcode('[smartslider3 slider=5]');?>
				</div>
			</div>
		</div>
		<div id="content" class="container clearfix">
			<div class="row clearfix">				
				<div class="noticia col-md-12">
					<h2 class="item">Noticias</h2>
					<h3><?php the_title();?></h3>	
					<?php if(have_posts()) : while(have_posts()) : the_post();?>
						<div id="date" style="color: #8baabf; font-weight: bold;">
							<?php the_date();?>
						</div>
						<p><br></p>
						<?php the_content();?>	
					<?php endwhile; endif;?>
				</div>		
			</div>
		</div>
	</div>
</div>
<?php get_footer();?>