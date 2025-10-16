<?php /* Template Name: Universidade */ ?>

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
		<?php $wpb_all_query = new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page' => 10)); ?>
		<div id="content" class="container clearfix">
			<div id="noticias" class="col-md-9">
				<h2 class="item">Noticias</h2>
				<?php if ( $wpb_all_query->have_posts() ) : ?>
				<?php while ( $wpb_all_query->have_posts() ) : $wpb_all_query->the_post(); ?>
					<div class="noticia">
						<div id="img">
							<?php if(has_post_thumbnail()):?>
								<a href="<?php the_permalink();?>"><?php the_post_thumbnail('smallest'); ?></a>
							<?php endif;?>
						</div>
						<h5><a href="<?php the_permalink();?>"><?php the_title();?></a></h5>				
						<div id="resumo">					
							<?php the_excerpt();?>
						</div>
					</div>
				<?php endwhile; endif;?>					
				<div class="pagination">
					<a href="<?php echo home_url('/Noticias/'); ?>">
						<b>[ Mais Notícias ]</b>
					</a>													
				</div>
			</div>			
			<?php include 'sidebar.php' ?>											
		</div>
	</div>
</div>
<?php include 'banner.php' ?>
<?php get_footer();?>