<?php
/**
 * The template for displaying the footer
 *
 * @package hello-elementor-isi
 */

defined( 'ABSPATH' ) || die();
?>

<!-- ===================== FOOTER ===================== -->
<footer class="bg-slate-900 text-white">
  <div class="max-w-7xl mx-auto px-6 pt-16 pb-8">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-12 pb-12 border-b border-white/10">

      <!-- Brand col -->
      <div class="md:col-span-2">
        <div class="flex items-center gap-3 mb-5">
          <div class="w-11 h-11 bg-primary-mid rounded-xl flex items-center justify-center font-black text-[15px] shadow-lg">IS</div>
          <span class="font-display font-extrabold text-xl tracking-tight">ISI SUPTECH</span>
        </div>
        <p class="text-slate-400 text-sm leading-relaxed mb-6 max-w-xs">
          L'institution de reference pour les metiers du numerique et de la gestion technologique en Cote d'Ivoire depuis 2003.
        </p>
        <div class="flex gap-3">
          <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-primary-mid flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[17px]">public</span>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-primary-mid flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[17px]">groups</span>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-white/10 hover:bg-primary-mid flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[17px]">share</span>
          </a>
        </div>
      </div>

      <!-- Formations -->
      <div>
        <h5 class="font-bold text-white text-xs uppercase tracking-widest mb-5">Formations</h5>
        <ul class="space-y-3">
          <li><a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">Pole Informatique</a></li>
          <li><a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">Pole Gestion</a></li>
          <li><a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">Master RESI</a></li>
          <li><a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">Formations Pro</a></li>
        </ul>
      </div>

      <!-- Liens -->
      <div>
        <h5 class="font-bold text-white text-xs uppercase tracking-widest mb-5">Liens Utiles</h5>
        <ul class="space-y-3">
          <li><a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">Admissions</a></li>
          <li><a href="#" class="text-slate-400 text-sm hover:text-white transition-colors">Espace Etudiant</a></li>
          <li><a href="#" class="text-slate-400 text-sm hover:text-white transition-colors">Reseau Alumni</a></li>
          <li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>" class="text-slate-400 text-sm hover:text-white transition-colors">A Propos</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h5 class="font-bold text-white text-xs uppercase tracking-widest mb-5">Contact</h5>
        <ul class="space-y-3 text-slate-400 text-sm">
          <li class="flex items-start gap-2">
            <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">location_on</span>
            <span>Cocody Angre, Abidjan, Cote d'Ivoire</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">phone</span>
            <span>+225 27 22 XX XX XX</span>
          </li>
          <li class="flex items-start gap-2">
            <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">mail</span>
            <a href="mailto:contact@isi-suptech.ci" class="hover:text-white transition-colors">contact@isi-suptech.ci</a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-slate-500 text-xs">&copy; <?php echo date( 'Y' ); ?> ISI SUPTECH. Excellence Institutionnelle & Precision Technique.</p>
      <div class="flex gap-6">
        <a href="#" class="text-slate-500 hover:text-slate-300 text-xs transition-colors">Mentions Legales</a>
        <a href="#" class="text-slate-500 hover:text-slate-300 text-xs transition-colors">Confidentialite</a>
        <a href="#" class="text-slate-500 hover:text-slate-300 text-xs transition-colors">CGU</a>
      </div>
    </div>
  </div>
</footer>

<script>
/**
 * FAQ Accordion Toggle function
 */
function toggleFaq(btn) {
  const answer = btn.nextElementSibling;
  const icon = btn.querySelector('.faq-icon');
  if (answer && icon) {
    answer.classList.toggle('open');
    icon.classList.toggle('rotate');
  }
}
</script>

<?php wp_footer(); ?>
</body>
</html>
