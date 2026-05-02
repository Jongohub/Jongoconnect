<?php

if (! function_exists('renderAvatar')) {
    /**
     * Render avatar — uploaded image if exists, else logo.png as default.
     */
    function renderAvatar(?string $file, string $name, int $size = 36, string $radius = '10px'): string
    {
        if (! empty($file) && file_exists(FCPATH . 'uploads/avatars/' . $file)) {
            $url = base_url('uploads/avatars/' . $file);
        } else {
            $url = base_url('assets/img/default.jpg');
        }

        return '<img src="' . $url . '" alt="' . esc($name) . '"
                    style="width:' . $size . 'px;height:' . $size . 'px;border-radius:' . $radius . ';
                           object-fit:cover;flex-shrink:0;display:block;background:#e2e8f0">';
    }
}
