<?php /* Template Name: Home */ ?>

<!DOCTYPE html>
<html>
	<head>
		<?php wp_head();?>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
	</head>
		<body <?php body_class();?>>
		<?php include 'menu_home.php' ?>
		<?php echo do_shortcode('[smartslider3 slider="7"]');?>
		<div id="body" class="container clearfix">
			<div class="container clearfix">
				<h1>Bem vindo</h1>
			</div>
			<div id="bv">
			<div class="container clearfix">
				<div class="row clearfix">
					<p>
						Fundada em Lisboa, em 28 de Junho de 1986, pela Cooperativa de Ensino Universidade
						Lusíada que, pelo Decreto-Lei n.º 117/2003, de 14 de Junho, se transformou na 
						Fundação Minerva - Cultura - Ensino e Investigação Científica, a Universidade 
						Lusíada rapidamente alargou as suas actividades ao Porto (22 de Março de 1989) 
						e a Vila Nova de Famalicão e, mais tarde, à República Popular de Angola e 
						à República Democrática de São Tomé e Príncipe.					
					</p>
					<img src="http://localhost/wordpress/wp-content/uploads/2020/07/fundacao_minerva.jpg" 
						alt="Fundação">
				</div>
			</div>
			</div>
			<div class="container clearfix">
				<h1>Missão</h1>
			</div>
			<div id="mi">
			<div class="container clearfix">
				<div class="row clearfix">
					<p>
						Nas Universidades Lusíada procuramos educar e formar homens e mulheres com um forte 
						sentido de cidadania, comprometidos com os valores éticos, sociais, culturais e 
						profissionais, contribuindo, através do ensino, da pesquisa e da divulgação científica
						, para o desenvolvimento sustentável da sociedade. Promovemos, assim, o 
						desenvolvimento integral dos nossos alunos, preparando-os como pessoas, como cidadãos 
						e como profissionais capazes de se integrarem no mundo do trabalho e intervirem na 
						sociedade de forma equilibrada, com uma formação humanista, crítica e reflexiva, que 
						coloquem a ciência e a técnica sempre ao serviço do homem, colaborando através dos 
						conhecimentos adquiridos na Universidade para a construção de um mundo melhor, 
						baseando-se no respeito dos valores humanos e das exigências da justiça.
						<br>
						Lutamos para que cada um de nossos alunos consiga alcançar as suas metas na vida como 
						participante competente da sociedade, num mundo em constantes mudanças e crescente 
						concorrência global. Promovemos um ambiente aberto e cosmopolita onde todos os nossos 
						alunos têm oportunidade de contribuir, aprender e crescer. Queremos que cada indivíduo
						se sinta respeitado, tratado com justiça, cercado de atenções e envolvido. Acima de 
						tudo, nós nas Universidades Lusíada queremos um ambiente propício à satisfação 
						decorrente das realizações e amizades. Mantendo-nos sempre ligados às nossas tradições
						, procuramos diminuir a distância entre os princípios e a prática.
						<br>
						Queremos ser uma referência entre as Universidades Europeias e as dos Países de 
						Língua Oficial Portuguesa devido à excelência do ensino oferecido, à produtividade 
						cientĩfica e à qualidade dos serviços prestados.
						<br>
						O rigor na produção do conhecimento, o compromisso com a sociedade e a qualidade de 
						ensino são os pilares da proposta educacional das Universidades Lusíada.
						<br>
						A missão das Universidades Lusíada é, assim, formar líderes.											
					</p>	
					<img src="http://localhost/wordpress/wp-content/uploads/2020/07/reitoria.jpg"
					alt="Reitoria">
				</div>
			</div>
			</div>
			<div class="container clearfix">
				<h1>Fundação</h1>
			</div>
			<div id="con">
				<div class="container clearfix">
					<div class="row clearfix">
						<div class="col-md-4">
							<img src="http://localhost/wordpress/wp-content/uploads/2020/07/UNIV-Lusiada-Famalicao-704748002099632212_n.jpg"
							alt="Famalicão">
							<h5>Famalicão</h5>
							<p>
								Largo Tinoco de Sousa
								<br>
								4760-108 V.N.Famalicão
								<br>
								Tel: 252 309 200
								<br>
								Fax: 252 376 363
								<br>
								Email: 
								<a href="mailto:info@fam.ulusiada.pt">info@fam.ulusiada.pt</a>
							</p>
						</div>
						<div class="col-md-4">
							<img src="http://localhost/wordpress/wp-content/uploads/2020/07/universidade.jpg"
							alt="Porto">
							<h5>Porto</h5>
								<p>
									Largo Tinoco de Sousa
									<br>
									4760-108 V.N.Famalicão
									<br>
									Tel: 252 309 200
									<br>
									Fax: 252 376 363
									<br>
									Email: 
									<a href="mailto:info@fam.ulusiada.pt">info@fam.ulusiada.pt</a>
								</p>
						</div>
						<div class="col-md-4">
							<img src="http://localhost/wordpress/wp-content/uploads/2020/07/0001.jpg"
							alt="Lisboa">
							<h5>Lisboa</h5>
							<p>
								Largo Tinoco de Sousa
								<br>
								4760-108 V.N.Famalicão
								<br>
								Tel: 252 309 200
								<br>
								Fax: 252 376 363
								<br>
								Email: 
								<a href="mailto:info@fam.ulusiada.pt">info@fam.ulusiada.pt</a>
							</p>	
						</div>
					</div>
				</div>
			</div>
		<?php wp_footer();?>
	</body>
</html>