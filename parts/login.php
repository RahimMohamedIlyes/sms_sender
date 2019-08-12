    <?php if(!empty($_SESSION['errors'])) : ?>
        <div class="alert alert-danger"><?php echo $_SESSION['errors'][0]?></div>
    <?php endif; ?>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-4 login-sec">
            <h2 class="text-center">Se connecter</h2>
            <form class="login-form" method="post" action="">
                <div class="form-group">
                    <label for="inputEmail">Email</label>
                    <input name="email" type="email" id="inputEmail" class="form-control" placeholder="Email address" required autofocus>

                </div>
                <div class="form-group">
                    <label for="inputPassword" class="text-uppercase">Mot de passe</label>
                    <input name="pwd" type="password" id="inputPassword" class="form-control" placeholder="Password" required>
                </div>


                <div class="form-check">
                   
                    <button type="submit"  name="loginSubmit" class="btn btn-login float-right">Connexion</button>
                </div>

            </form>
            <div class="copy-text">Créé par <a href="http://adnclients.com">FMT Stratégie et Performance</a></div>
        </div>
        <div class="col-md-8 banner-sec">
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img class="d-block img-fluid" src="media/Gestion-des-donnees.jpg" alt="First slide" height="100%" width="100%">
                        <div class="carousel-caption d-none d-md-block">
                            <div class="banner-text">
                                <h2>Bienvenue dans SMS sender</h2>
                                <p>Ici, vous pouvez créer un campagne SMS pour n'importe quel concessionnaire faisant partie du groupe FMT</p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img class="d-block img-fluid"  src="media/ServicesKonducto.jpg"  alt="First slide" width="100%">

                        <div class="carousel-caption d-none d-md-block">
                            <div class="banner-text">
                                <h2>Consulter les campagnes passées</h2>
                                <p> Vous pouvez consulter tous les types de campagnes qui ont déjà eu lieu</p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img class="d-block img-fluid" src="media/ServicesConquete.jpg" alt="First slide" width="100%">
                        <div class="carousel-caption d-none d-md-block">
                            <div class="banner-text">
                                <h2>Vous connecter</h2>
                                <p>Rentrer vos informations pour commencer la création de nouvelles campagnes </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>