<footer class="pt-24 pb-26 md:pt-36 md:pb-10 px-4  bg-[#fff] bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo esc_url(get_template_directory_uri() . '/assets/objets/overlay-texturepapier.png'); ?>');">
  <!-- card footer container -->
  <div class="card-container bg-beige max-w-[1440px] mx-auto rounded-[24px] md:rounded-[40px] p-6 md:p-10 border-t-2 border-x-2 border-b-8 border-black footer-card mb- md:mb-16">

    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-12 md:grid-cols-2 ">

      <!-- logo + description + réseaux sociaux -->
      <div class="flex flex-col gap-4 text-left">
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

      <!-- menu footer -->
      <nav class="text-black">
        <h3 class="mb-4 text-orange text-[1.5rem] font-bold archivo">Navigation</h3>
        <ul class="flex flex-col gap-4 font-bold">
          <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-orange ease-in-out duration-200 text-[1.25rem]">Accueil</a></li>
          <li><a href="<?php echo esc_url(home_url('/programmation/')); ?>" class="hover:text-orange ease-in-out duration-200 text-[1.25rem]">Programmation</a></li>
          <li><a href="<?php echo esc_url(home_url('/communaute/')); ?>" class="hover:text-orange ease-in-out duration-200 text-[1.25rem]">Communauté</a></li>
          <li><a href="<?php echo esc_url(home_url('/a-propos/')); ?>" class="hover:text-orange ease-in-out duration-200 text-[1.25rem]">À propos</a></li>
          <li><a href="<?php echo esc_url(home_url('/soutenir/')); ?>" class="hover:text-orange ease-in-out duration-200 text-[1.25rem]">Nous soutenir</a></li>
        </ul>
      </nav>

      <!-- contact -->
      <div class="flex flex-col gap-4 text-black">
        <h3 class="mb-0 text-orange text-[1.5rem] font-bold archivo">Contact</h3>
        <p class="text-lg">Matane (Québec)</p>
        <p class="text-lg">418 000-0000</p>
        <p class="text-lg break-words">courriel@radiolamatanie.ca</p>
      </div>

      <!-- en ondes -->
      <div class="flex flex-col gap-4 text-black">
        <h3 class="mb-0 text-orange text-[1.5rem] font-bold archivo">En direct</h3>
        <p class="text-lg">Écoutez-nous en direct, partout dans La Matanie!</p>



        <!-- btn faire un don -->
        <a href="<?php echo esc_url(function_exists('efc_get_template_page_url') ? efc_get_template_page_url('templates/template-soutenir.php', '/soutenir/') : home_url('/soutenir/')); ?>"
          class="bg-white text-black font-bold no-underline text-center p-4 w-full md:w-50  rounded-[30px] btn-press">
          Faire un don
        </a>
      </div>

    </div>

    <!-- copyright -->
    <div class="mt-10 pt-6 border-t-2 border-black opacity-40 flex flex-col sm:flex-row sm:justify-between gap-2">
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