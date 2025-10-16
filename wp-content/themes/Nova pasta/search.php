<?php get_header();?>
<?php include 'menu-uni.php' ?>
<div id="body" class="container clearfix">	
	<div class="row clearfix">
		<?php include 'networks.php'?>
		<div id="content" class="container clearfix">
			<div class="row clearfix">
				<div class="noticia col-md-12">
					<h2 class="item">Pesquisou por: <?php the_search_query(); ?></h2>
					<?php if(have_posts()) : while(have_posts()) : the_post(); ?>					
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
					<?php endwhile; else : ?>
						<p>Erro: A pesquisa que efectou não devolveu resultados. 
						Verifique se as palavras estão escritas correctamente e tente de novo.</p>
					<?php endif;?>
					<div class="pagination container clearfix">					
						<div class="nav-next col-md-6" style="font-weight: bold;">
							<?php next_posts_link(); ?>
						</div>
						<div class="nav-previous col-md-6" style="font-weight: bold;">
							<?php previous_posts_link(); ?>
						</div>												
					</div>
				</div>
		</div>
		</div>
	</div>
</div>
<?php get_footer();?>