<footer class="pt-24 pb-28 md:pt-36 md:pb-32 px-4 md:px-12 lg:px-14 xl:px-4 bg-[#fff] bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
  <!-- card footer container -->
  <div class="card-container bg-beige max-w-[1440px] mx-auto rounded-3xl md:rounded-4xl p-6 md:p-10 border-t-2 border-x-2 border-b-8 border-black footer-card">

    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3 lg:gap-12">

      <!-- logo + description + réseaux sociaux -->
      <div class="flex flex-col gap-4 text-left sm:col-span-2 lg:col-span-1">
        <img class="w-48 md:w-64 h-auto" src="https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/11/Logo-horizontal-pop-lilas-scaled.png" alt="logo mauve">

        <p class="text-lg text-black mt-4">
          La radio communautaire de La Matanie, par et pour les gens d’ici.
        </p>

        <div class="flex mt-6 items-center gap-4">
          <a href="https://www.facebook.com/radiolamatanie">
            <img class="w-8 h-8 hover:scale-110 ease-in-out duration-200" src="https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/11/facebook-app-symbol.png" alt="icon facebook">
          </a>
          <a href="">
            <img class="w-8 h-8 hover:scale-110 ease-in-out duration-200" src="https://projet4.timmatane.ca/2026/efc/eq1/wp-content/uploads/2026/11/youtube.png" alt="icon youtube">
          </a>
        </div>
      </div>

      <!-- contact -->
      <?php
      // on prend le texte nous joindre de la page a propos (1 ligne = 1 paragraphe)
      $footer_contact_lines = [];
      $footer_about_pages = get_pages([
        'meta_key'    => '_wp_page_template',
        'meta_value'  => 'templates/template-about.php',
        'number'      => 1,
        'post_status' => 'publish',
      ]);
      if (!empty($footer_about_pages) && function_exists('get_field')) {
        $footer_contact_texte = (string) get_field('nous_joindre_texte', $footer_about_pages[0]->ID);
        $footer_contact_texte = preg_replace('~<br\s*/?>|</p>~i', "\n", $footer_contact_texte);
        $footer_contact_texte = html_entity_decode(wp_strip_all_tags($footer_contact_texte), ENT_QUOTES, 'UTF-8');
        foreach (preg_split('~\R~', $footer_contact_texte) as $line) {
          $line = trim($line);
          if ($line !== '') {
            $footer_contact_lines[] = $line;
          }
        }
      }
      if (empty($footer_contact_lines)) {
        $footer_contact_lines = ['Matane (Québec)', '418 000-0000', 'courriel@radiolamatanie.ca'];
      }
      ?>
      <div class="flex flex-col gap-4 text-black lg:justify-self-center">
        <h3 class="mb-0 text-orange text-[1.5rem] font-bold archivo">Nous joindre</h3>
        <?php foreach ($footer_contact_lines as $line) : ?>
          <p class="text-lg break-words">
            <?php if (is_email($line)) : ?>
              <a href="mailto:<?php echo esc_attr($line); ?>" class="text-black no-underline hover:text-orange ease-in-out duration-200"><?php echo esc_html($line); ?></a>
            <?php elseif (preg_match('~^\+?[\d\s().-]{10,}$~', $line)) : ?>
              <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $line)); ?>" class="text-black no-underline hover:text-orange ease-in-out duration-200"><?php echo esc_html($line); ?></a>
            <?php else : ?>
              <?php echo esc_html($line); ?>
            <?php endif; ?>
          </p>
        <?php endforeach; ?>
      </div>

      <!-- en ondes -->
      <div class="flex flex-col gap-4 text-black">
        <h3 class="mb-0 text-orange text-[1.5rem] font-bold archivo">En direct</h3>
        <p class="text-lg">Écoutez-nous en direct, partout dans La Matanie!</p>



        <!-- btn faire un don -->
        <a href="<?php echo esc_url(function_exists('efc_get_template_page_url') ? efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/') : home_url('/soutenir/')); ?>"
          class="bg-white text-black font-bold no-underline text-center p-4 w-full md:w-50  rounded-full btn-press">
          Faire un don
        </a>
      </div>
    </div>

    <!-- copyright -->
    <div class="mt-10 pt-6 border-t-2 border-black/40 flex flex-col gap-3 md:flex-row md:flex-wrap md:items-center md:justify-between">
      <p class="text-sm text-black ">
        <?php bloginfo('name'); ?>, tous droits réservés &copy; <?php echo esc_html(date('Y')); ?>
      </p>
      <a href="https://cgmatane.sharepoint.com/:w:/r/sites/Section_A26-58251KMT-00101/_layouts/15/doc2.aspx?action=edit&sourcedoc=%7B25ff459e-594b-4e71-a973-08a530cfff15%7D&wdExp=TEAMS-TREATMENT&web=1" class="text-sm text-black hover:text-orange ease-in-out duration-200">
        politique de rotation musicale
      </a>
      <a href="https://cgmatane.sharepoint.com/sites/Section_A26-58251KMT-00101/Supports%20de%20cours/_EFC/Documents%20du%20client/Re%CC%80glements%20ge%CC%81ne%CC%81raux%20-%20adopte%CC%81s%2020251119.pdf?CT=1796745477327&OR=ItemsView&wdOrigin=TEAMSFILE.FILEBROWSER.DOCUMENTLIBRARY" class="text-sm text-black hover:text-orange ease-in-out duration-200">
        politique de confidentialité
      </a>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>