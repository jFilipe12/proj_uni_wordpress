<?php /* Template Name: Academia */ ?>

<?php get_header();?>
<?php include 'menu-aca.php' ?>
<div id="body" class="container clearfix">
	<div class="row clearfix">
		<?php include 'networks.php'?>
		<div id="content" class="container clearfix">
			<div class="row clearfix">
				<div class="noticia col-md-12">
					<h2 class="item">Academia</h2>		
					<?php if(have_posts()) : while(have_posts()) : the_post();?>
						<?php the_content();?>
					<?php endwhile; endif;?>	
				</div>						
			</div>		
		</div>
	</div>
</div>	
<?php get_footer();?>