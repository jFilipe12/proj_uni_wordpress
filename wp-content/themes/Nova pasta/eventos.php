<?php /* Template Name: Eventos */ ?>
<?php get_header();?>
<?php include 'menu-uni.php' ?>
<div id="body" class="container clearfix">	
	<div class="row clearfix">
		<?php include 'networks.php'?>
		<div id="content" class="container clearfix">
			<h1><?php the_title();?></h1>	
			<?php if(have_posts()) : while(have_posts()) : the_post();?>	
				<?php the_content();?>	
			<?php endwhile; endif;?>	
		</div>
	</div>
</div>
<?php get_footer();?>