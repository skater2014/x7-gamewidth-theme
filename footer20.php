 		</div><!-- page-wrap -->
 		<footer id="foot">
			<div class="container">

				<div class="top-foot">
					<div class="foot-col">
						<?php dynamic_sidebar('footer-1'); ?>
					</div>
					<div class="foot-col">
						<?php dynamic_sidebar('footer-2'); ?>
					</div>
					<div class="foot-col">
						<?php dynamic_sidebar('footer-3'); ?>
					</div>
					<div class="clear"></div>
				</div><!-- top-foot -->

				<div class="bottom-foot">
					<div class="copyright">
						© 2020 All Rights Reserved. Powered by <a href="https://dessign.net/best-free-video-wordpress-themes/">WordPress</a></div>
					</div><!-- copyright -->
					<div class="foot-socials">
						<ul>
							<?php
								$socials = array('twitter','facebook','google-plus','instagram','pinterest','vimeo','youtube','linkedin');
								for($i=0;$i<count($socials);$i++){
									$url = '';
									$s = $socials[$i];
									$url = dess_setting('dess_'.$s);
									echo ($url != '' ? '<li><a target="_blank" href="'.$url.'"><img src="'.esc_url( get_stylesheet_directory_uri() ).'/images/'.$s.'-icon.png" alt="'.$s.'" /></a></li>':'');
								}
							?>
						</ul>
					</div><!-- foot-socials -->
					<div class="clear"></div>
				</div><!-- bottom-foot -->
				
			</div><!-- container -->
		</footer>
		<?php wp_footer(); ?>
	</body>
</html>