<?php

test('health endpoint is ok', function () {
    $this->get('/up')->assertOk();
});
