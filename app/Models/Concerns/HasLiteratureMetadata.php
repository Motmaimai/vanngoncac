<?php

namespace App\Models\Concerns;

trait HasLiteratureMetadata
{
    public function initializeHasLiteratureMetadata(): void
    {
        $this->mergeFillable([
            'original_name', 'short_description', 'meta_title', 'meta_description', 'references',
            'artwork_key', 'banner_path', 'catalog_status', 'sort_order',
        ]);
        $this->mergeCasts(['references' => 'array', 'sort_order' => 'integer']);
    }
}
