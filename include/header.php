<?php
require_once("../admin/includes/classes/block.class.php");
$block = new Block();
$result1 = $block->get_all_block();
$data_social="";
if($result1 !== false)
{
	foreach($result1 as $key => $row1)
	{
		if($row1['block_name'] == "social icon")
		{
		$data_social .=$row1['block_detail'];
		}
	}
}
?>
<nav>
      <div class="nav-wrapper">
        <div class="row">
          <div class="col s12 m2">
            <a href="#" data-activates="mobile-demo" class="button-collapse"><i class="material-icons">menu</i></a>

            <a href="home.php" class="brand-logo">
              <img src="img/servu-small.jpg" class="responsive-img">
            </a>
          </div>

          <div class="col s12 m10 offset-m2">
            <ul class="left hide-on-med-and-down topmenu">
              <li><a href="home.php" class="waves-effect waves-royal-blue">Home</a></li>
              <li><a class="dropdown-button waves-effect waves-royal-blue" href="#" data-activates="dropdown1">About Us<i class="material-icons right">arrow_drop_down</i></a></li>
              <li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
              <li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
<!--              <li><a href="Servu-Profile.pdf" class="waves-effect waves-royal-blue">Download Profile</a></li>-->
              <li><a href="#" class="center-align" target="blank"><i class="fa fa-facebook-square fa-2"></i></a></li>
              <li><a href="#" class="center-align" target="blank"><i class="fa fa-linkedin-square fa-2"></i></i></a></li>
            </ul>

            <ul id="dropdown1" class="dropdown-content">
              <li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
              <li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
              <li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
              <li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
              <li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
              <li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
              <li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
            </ul>

            <ul class="side-nav" id="mobile-demo">
              <li><a class="waves-effect waves-royal-blue active" href="index.php">Home</a></li>
              <li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
              <li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
              <li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
              <li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
              <li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
              <li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
              <li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
              <li><a class="waves-effect waves-royal-blue" href="clients.php">Clients</a></li>
              <li><a class="waves-effect waves-royal-blue" href="contact.php">Contact</a></li>
<!--              <li><a class="waves-effect waves-royal-blue" href="Servu-Profile.pdf" target="_blank">Download Profile</a></li>-->
              <?php echo $data_social;?>
            </ul>
          </div>

        </div>

      </div>
    </nav>