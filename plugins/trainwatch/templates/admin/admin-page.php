<?php
/**
 * Admin page
 *
 * @package trainwatch
 */

?>

<div>
	<h2 class="trainwatch-title">Please (re)enter your Open NS API key</h2>
	<p>For more info, see the <a href="https://apiportal.ns.nl/">NS API portal</a></p>
	<label for="api_key">API key:</label>
	<form class="trainwatch-admin-form" method="post" action="">
		<input required type="password" name="api_key" id="api_key">
		<button type="submit" name="train_watch_save">Save</button>
		<?php
			settings_fields( 'trainwatch-admin-page' );
		?>
	</form>
</div>