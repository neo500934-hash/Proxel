@extends('admin.layouts.app')

@section('title', 'Icons')

@section('content')
    <div class="container-fluid p-0">

        <div class="mb-3">
            <h1 class="h3 d-inline align-middle">Feather</h1>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Feather Icons</h3>
                <h6 class="card-subtitle text-muted">Simply beautiful open source icons</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-3">
                        @foreach (['activity', 'airplay', 'alert-circle', 'alert-octagon', 'alert-triangle', 'align-center', 'align-justify', 'align-left', 'align-right', 'anchor', 'aperture', 'archive', 'arrow-down', 'arrow-down-circle', 'arrow-down-left', 'arrow-down-right', 'arrow-left', 'arrow-left-circle', 'arrow-right', 'arrow-right-circle', 'arrow-up', 'arrow-up-circle', 'arrow-up-left', 'arrow-up-right', 'at-sign', 'award', 'bar-chart', 'bar-chart-2', 'battery', 'battery-charging', 'bell', 'bell-off', 'bluetooth', 'bold', 'book', 'book-open', 'bookmark', 'box', 'briefcase', 'calendar', 'camera', 'camera-off', 'cast', 'check', 'check-circle', 'check-square', 'chevron-down', 'chevron-left', 'chevron-right', 'chevron-up', 'chevrons-down', 'chevrons-left', 'chevrons-right', 'chevrons-up', 'chrome', 'circle', 'clipboard', 'clock', 'cloud', 'cloud-drizzle', 'cloud-lightning', 'cloud-off', 'cloud-rain', 'cloud-snow', 'code', 'codepen', 'command'] as $icon)
                            <div class="mb-2">
                                <i class="align-middle me-2" data-feather="{{ $icon }}"></i> <span
                                    class="align-middle">{{ $icon }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        @foreach (['compass', 'copy', 'corner-down-left', 'corner-down-right', 'corner-left-down', 'corner-left-up', 'corner-right-down', 'corner-right-up', 'corner-up-left', 'corner-up-right', 'cpu', 'credit-card', 'crop', 'crosshair', 'database', 'delete', 'disc', 'dollar-sign', 'download', 'download-cloud', 'droplet', 'edit', 'edit-2', 'edit-3', 'external-link', 'eye', 'eye-off', 'facebook', 'fast-forward', 'feather', 'file', 'file-minus', 'file-plus', 'file-text', 'film', 'filter', 'flag', 'folder', 'folder-minus', 'folder-plus', 'git-branch', 'git-commit', 'git-merge', 'git-pull-request', 'github', 'gitlab', 'globe', 'grid', 'hard-drive', 'hash', 'headphones', 'heart', 'help-circle', 'home', 'image', 'inbox', 'info', 'instagram', 'italic', 'layers', 'layout', 'link', 'link-2', 'linkedin', 'list', 'loader'] as $icon)
                            <div class="mb-2">
                                <i class="align-middle me-2" data-feather="{{ $icon }}"></i> <span
                                    class="align-middle">{{ $icon }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        @foreach (['lock', 'log-in', 'log-out', 'mail', 'map', 'map-pin', 'maximize', 'maximize-2', 'menu', 'message-circle', 'message-square', 'mic', 'mic-off', 'minimize', 'minimize-2', 'minus', 'minus-circle', 'minus-square', 'monitor', 'moon', 'more-horizontal', 'more-vertical', 'move', 'music', 'navigation', 'navigation-2', 'octagon', 'package', 'paperclip', 'pause', 'pause-circle', 'percent', 'phone', 'phone-call', 'phone-forwarded', 'phone-incoming', 'phone-missed', 'phone-off', 'phone-outgoing', 'pie-chart', 'play', 'play-circle', 'plus', 'plus-circle', 'plus-square', 'pocket', 'power', 'printer', 'radio', 'refresh-ccw', 'refresh-cw', 'repeat', 'rewind', 'rotate-ccw', 'rotate-cw', 'rss', 'save', 'scissors', 'search', 'send', 'server', 'settings', 'share', 'share-2', 'shield', 'shield-off'] as $icon)
                            <div class="mb-2">
                                <i class="align-middle me-2" data-feather="{{ $icon }}"></i> <span
                                    class="align-middle">{{ $icon }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        @foreach (['shopping-bag', 'shopping-cart', 'shuffle', 'sidebar', 'skip-back', 'skip-forward', 'slack', 'slash', 'sliders', 'smartphone', 'speaker', 'square', 'star', 'stop-circle', 'sun', 'sunrise', 'sunset', 'tablet', 'tag', 'target', 'terminal', 'thermometer', 'thumbs-down', 'thumbs-up', 'toggle-left', 'toggle-right', 'trash', 'trash-2', 'trending-down', 'trending-up', 'triangle', 'truck', 'tv', 'twitter', 'type', 'umbrella', 'underline', 'unlock', 'upload', 'upload-cloud', 'user', 'user-check', 'user-minus', 'user-plus', 'user-x', 'users', 'video', 'video-off', 'voicemail', 'volume', 'volume-1', 'volume-2', 'volume-x', 'watch', 'wifi', 'wifi-off', 'wind', 'x', 'x-circle', 'x-square', 'zap', 'zap-off', 'zoom-in', 'zoom-out'] as $icon)
                            <div class="mb-2">
                                <i class="align-middle me-2" data-feather="{{ $icon }}"></i> <span
                                    class="align-middle">{{ $icon }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
