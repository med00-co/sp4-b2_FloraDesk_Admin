
    </main>

    <footer class="bg-forest-950 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-8">

            <div class="flex flex-col md:flex-row justify-between items-center gap-6">

                <!-- Brand -->
                <div class="flex items-center gap-3">
                    <img src="assets/logo.png"
                         alt="FloraDesk Logo"
                         class="w-10 h-10 object-contain">

                    <div>
                        <p class="font-bold text-lg">FloraDesk Admin</p>
                        <p class="text-sm text-gray-300">
                            Gestion intelligente de votre espace végétal.
                        </p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="flex flex-wrap items-center gap-5 text-sm">
                    <a href="index.php" class="text-gray-300 hover:text-white transition-colors">
                        Dashboard
                    </a>

                    <a href="plantes.php" class="text-gray-300 hover:text-white transition-colors">
                        Plantes
                    </a>

                    <a href="commandes.php" class="text-gray-300 hover:text-white transition-colors">
                        Commandes
                    </a>
                </div>

            </div>

            <div class="border-t border-white/20 mt-6 pt-5 text-center">
                <p class="text-sm text-gray-300">
                    &copy; <?= date('Y') ?> FloraDesk Admin.
                    Tous droits réservés.
                </p>
            </div>

        </div>
    </footer>

</body>
</html>
