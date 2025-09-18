<header id="header_main">
    <div class="header_main_content">
        <nav class="uk-navbar">
            <!-- main sidebar switch -->
            <a href="#" id="sidebar_main_toggle" class="sSwitch sSwitch_left">
                <span class="sSwitchIcon"></span>
            </a>
            <!-- secondary sidebar switch
            <a href="#" id="sidebar_secondary_toggle" class="sSwitch sSwitch_right sidebar_secondary_check">
                <span class="sSwitchIcon"></span>
            </a>-->
            <div class="uk-navbar-flip">
                <ul class="uk-navbar-nav user_actions">
                    <?php
                    if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
                        ?>
                        <li data-uk-dropdown="{mode:'click'}">
                            <a href="#" class="user_action_icon"><i class="material-icons md-24 md-light">
                                    &#xE878;</i></a>
                            <div class="uk-dropdown uk-dropdown-xlarge uk-dropdown-flip uk-dropdown-scrollable">
                                <h3 class="heading_c uk-margin-bottom">Reports</h3>
                                <ul class="md-list md-list-addon">
                                    <li>
                                        <a href="repots_jobs.php">
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary">
                                                    &#xE8F9;</i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">JOB's</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">Click here for JOB Reports</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="repots_candidates.php">
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary">
                                                    &#xE7F0;</i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">Candidates</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">Click here for Candidates Reports</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="repots_bdo.php">
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary">
                                                    &#xE63B;</i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">Business Deveopment</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">Click here for BDO Reports</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="repots_employers.php">
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary">
                                                    &#xE7F0;</i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">Employers</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">Click here for Employers Reports</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="repots_revenue.php">
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary">
                                                    &#xE53E;</i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">Revenue</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">Click here for Revenue Reports</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li data-uk-dropdown="{mode:'click'}">
                            <a href="#" class="user_action_icon"><i class="material-icons md-24 md-light">
                                    &#xE7F4;</i><span class="uk-badge" id="total_logs">0</span></a>
                            <div class="uk-dropdown uk-dropdown-xlarge uk-dropdown-flip uk-dropdown-scrollable">
                                <ul class="md-list md-list-addon">

                                    <div id="results">
                                        <li>
                                            <div class="md-list-addon-element">
                                                <i class="md-list-addon-icon material-icons uk-text-primary"></i>
                                            </div>
                                            <div class="md-list-content">
                                                <span class="md-list-heading">Notifications</span>
                                                <span class="uk-text-small uk-text-muted uk-text-truncate">No New Notifications...</span>
                                            </div>
                                        </li>
                                    </div>

                                </ul>
                            </div>
                        </li>
                        <?php
                    }
                    ?>
                    <li data-uk-dropdown="{mode:'click'}">
                        <a href="#" class="user_action_image"><img class="md-user-image" src="assets/img/logo_main1.png"
                                                                   alt=""/></a>
                        <div class="uk-dropdown uk-dropdown-small uk-dropdown-flip">
                            <ul class="uk-nav js-uk-prevent">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
    <div class="header_main_search_form">
        <i class="md-icon header_main_search_close material-icons">&#xE5CD;</i>
        <form class="uk-form">
            <input type="text" class="header_main_search_input"/>
            <button class="header_main_search_btn uk-button-link"><i class="md-icon material-icons">&#xE8B6;</i>
            </button>
        </form>
    </div>
</header><!-- main header end -->
<!-- common functions -->
<script src="./assets/js/common.min.js"></script>
<script>
    $(document).ready(function () {
        function get_log_value() {
            $.ajax({
                url: "includes/header_log_content.php",
                cache: false,
                dataType: "json",
                success: function (data_log) {
                    if (data_log.log != '') {
                        $("#results").html(data_log.log);
                        $("#total_logs").html(data_log.total);
                    }
                }
            });
        }

        setInterval(get_log_value, 5000);
    });
</script>