<?php
function f()
{
    ?>
    <p>
        Logged in as <strong><?php echo $this->user; ?></strong> | <a href="<?php echo $this->index; ?>?f=<?php echo $this->server->getMethodIndex('myAccount'); ?>">My Account</a> | <a href="http://<?php
echo $this->channel; ?>">Channel</a>
    </p>
    <?php
}
