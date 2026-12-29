<?php

it('counts users', function () {
    $userCount = rand(1, 10);

    expect($userCount)->toBeGreaterThan(rand());
});
