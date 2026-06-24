@extends('layouts.dashboard')

@section('content')
    <style>
        .completed-images-page {
            display: grid;
            gap: 22px;
            padding: 22px;
        }

        .completed-images-alert {
            padding: 14px 16px;
            border-radius: 14px;
            background: #ecfdf3;
            border: 1px solid #ccebd8;
            color: #166534;
            font-weight: 700;
        }

        .completed-images-error {
            padding: 14px 16px;
            border-radius: 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-weight: 700;
        }

        .completed-images-head,
        .completed-images-toolbar,
        .completed-images-modal-head,
        .completed-images-modal-actions {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .completed-images-head h3,
        .completed-images-toolbar h4,
        .completed-images-modal-head h4 {
            margin: 0;
        }

        .completed-images-head p,
        .completed-images-toolbar p,
        .completed-images-modal-head p {
            margin: 10px 0 0;
            color: #64748b;
            line-height: 1.7;
        }

        .completed-images-back,
        .completed-images-button,
        .completed-images-modal-cancel,
        .completed-images-modal-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 10px;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .completed-images-back,
        .completed-images-modal-cancel {
            background: #ffffff;
            color: #334155;
            border: 1px solid #d7dee8;
        }

        .completed-images-button,
        .completed-images-modal-submit {
            background: #b45309;
            color: #ffffff;
            box-shadow: 0 12px 24px rgba(180, 83, 9, 0.18);
        }

        .completed-images-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .completed-images-shell {
            display: grid;
            gap: 18px;
        }

        .completed-images-stage {
            display: grid;
            gap: 18px;
            padding: 20px;
            border-radius: 5px;

            background: #ffffff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
        }

        .completed-images-stage-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .completed-images-stage-head h5 {
            margin: 0;
            font-size: 1.06rem;
            color: #0f172a;
        }

        .completed-images-stage-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #dbe3ee;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .completed-images-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .completed-image-card {
            display: grid;
            gap: 10px;
            padding: 14px;
            border-radius: 14px;
            border: 1px solid #e5eaf1;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        }

        .completed-image-button {
            position: relative;
            border: 0;
            padding: 0;
            background: transparent;
            cursor: pointer;
        }

        .completed-image-button::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 12px;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.16), rgba(2, 6, 23, 0.56));
            pointer-events: none;
        }

        .completed-image-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            background: #f1f5f9;
            filter: brightness(0.8);
        }

        .completed-image-card span {
            color: #64748b;
            font-size: 0.84rem;
            word-break: break-word;
        }

        .completed-images-empty {
            padding: 24px;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
            background: #ffffff;
            color: #64748b;
        }

        .completed-images-modal {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.48);
            z-index: 80;
        }

        .completed-images-modal.is-open {
            display: flex;
        }

        .completed-images-modal-dialog {
            width: min(100%, 560px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.2);
        }

        .completed-images-modal-close {
            border: 0;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #f8fafc;
            color: #475569;
            font: inherit;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
        }

        .completed-images-modal-form,
        .completed-images-modal-field {
            display: grid;
            gap: 8px;
        }

        .completed-images-modal-field label {
            color: #475569;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .completed-images-modal-field input,
        .completed-images-modal-field select {
            width: 100%;
            border: 1px solid #d7dee8;
            border-radius: 12px;
            padding: 12px 14px;
            background: #ffffff;
            color: #0f172a;
            font: inherit;
        }

        .completed-images-viewer {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(2, 6, 23, 0.97);
            z-index: 120;
        }

        .completed-images-viewer.is-open {
            display: flex;
        }

        .completed-images-viewer-dialog {
            width: min(100%, 1100px);
            display: grid;
            gap: 16px;
        }

        .completed-images-viewer-topbar,
        .completed-images-viewer-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .completed-images-viewer-meta {
            color: #f8ede0;
        }

        .completed-images-viewer-meta strong,
        .completed-images-viewer-meta span {
            display: block;
        }

        .completed-images-viewer-meta span {
            margin-top: 6px;
            color: rgba(248, 237, 224, 0.76);
            font-size: 0.88rem;
        }

        .completed-images-viewer-stage {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff4e8;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .completed-images-viewer-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .completed-images-viewer-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            border: 0;
            border-radius: 14px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff6ee;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .completed-images-viewer-button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .completed-images-viewer-frame {
            position: relative;
            min-height: 68vh;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0.82), rgba(2, 6, 23, 0.44));
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .completed-images-viewer-image {
            max-width: 100%;
            max-height: 68vh;
            object-fit: contain;
            transform-origin: center center;
            transition: transform 0.18s ease;
            user-select: none;
        }

        .completed-images-viewer-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        .completed-images-viewer-nav.prev {
            left: 16px;
        }

        .completed-images-viewer-nav.next {
            right: 16px;
        }

        @media (max-width: 920px) {
            .completed-images-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .completed-images-page {
                padding: 18px;
            }

            .completed-images-head,
            .completed-images-toolbar,
            .completed-images-modal-head,
            .completed-images-modal-actions,
            .completed-images-viewer-topbar,
            .completed-images-viewer-controls {
                flex-direction: column;
                align-items: flex-start;
            }

            .completed-images-grid {
                grid-template-columns: 1fr;
            }

            .completed-images-viewer {
                padding: 14px;
            }

            .completed-images-viewer-frame {
                min-height: 52vh;
            }

            .completed-images-viewer-image {
                max-height: 52vh;
            }
        }
    </style>

    <div class="completed-images-page">
        @if (session('status'))
            <div class="completed-images-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="completed-images-error">{{ $errors->first() }}</div>
        @endif

        <div class="completed-images-head">
            <div>
                <h3>{{ $project->name }} Completed Images</h3>
                <p>Create stages, upload multiple images into each stage, and review the full site progress gallery here.</p>
            </div>

            <a href="{{ $backUrl }}" class="completed-images-back">Back to Project</a>
        </div>

        <section class="completed-images-stage">
            <div class="completed-images-toolbar">
                <div>
                    <h4>Stage-wise Image Gallery</h4>
                    <p>Create stages first, then upload one or more images and they will appear under the selected stage.</p>
                </div>

                <div class="completed-images-toolbar-actions">
                    <button type="button" class="completed-images-button" data-open-modal="stage-create-modal">Create Stages</button>
                    <button
                        type="button"
                        class="completed-images-button"
                        data-open-modal="images-upload-modal"
                        @disabled($completedImageStages->isEmpty())
                    >
                        Upload Images
                    </button>
                </div>
            </div>

            @if ($completedImageStages->count())
                <div class="completed-images-shell">
                    @foreach ($completedImageStages as $stage)
                        <section class="completed-images-stage">
                            <div class="completed-images-stage-head">
                                <h5>{{ $stage->name }}</h5>
                                <span class="completed-images-stage-pill">{{ $stage->images->count() }} Images</span>
                            </div>

                            @if ($stage->images->count())
                                <div class="completed-images-grid">
                                    @foreach ($stage->images as $image)
                                        <article class="completed-image-card">
                                            <button
                                                type="button"
                                                class="completed-image-button"
                                                data-gallery-item
                                                data-image-src="{{ route('dashboard.projects.completed-images.file', [$project, $image]) }}"
                                                data-image-name="{{ $image->file_name }}"
                                                data-stage-name="{{ $stage->name }}"
                                            >
                                                <img
                                                    src="{{ route('dashboard.projects.completed-images.file', [$project, $image]) }}"
                                                    alt="{{ $stage->name }} image"
                                                    loading="lazy"
                                                >
                                            </button>
                                            <span>{{ $image->file_name }}</span>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div class="completed-images-empty">No images uploaded in this stage yet. Use `Upload Images` to add photos here.</div>
                            @endif
                        </section>
                    @endforeach
                </div>
            @else
                <div class="completed-images-empty">No stages created yet. Click `Create Stages` to add the first stage, then upload images under it.</div>
            @endif
        </section>
    </div>

    <div id="stage-create-modal" class="completed-images-modal" aria-hidden="true">
        <div class="completed-images-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="stage-create-title">
            <div class="completed-images-modal-head">
                <div>
                    <h4 id="stage-create-title">Create Stage</h4>
                    <p>Type the stage name you want to use for completed image grouping.</p>
                </div>

                <button type="button" class="completed-images-modal-close" data-close-modal="stage-create-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.completed-images.stages.store', $project) }}" class="completed-images-modal-form">
                @csrf
                <input type="hidden" name="form_type" value="stage">

                <div class="completed-images-modal-field">
                    <label for="name">Stage Name</label>
                    <input id="name" name="name" type="text" value="{{ old('form_type') === 'stage' ? old('name') : '' }}" placeholder="Basement, Ground Floor, Finishing..." required>
                </div>

                <div class="completed-images-modal-actions">
                    <button type="button" class="completed-images-modal-cancel" data-close-modal="stage-create-modal">Cancel</button>
                    <button type="submit" class="completed-images-modal-submit">Save Stage</button>
                </div>
            </form>
        </div>
    </div>

    <div id="images-upload-modal" class="completed-images-modal" aria-hidden="true">
        <div class="completed-images-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="images-upload-title">
            <div class="completed-images-modal-head">
                <div>
                    <h4 id="images-upload-title">Upload Images</h4>
                    <p>Select a stage from the dropdown and upload multiple images together.</p>
                </div>

                <button type="button" class="completed-images-modal-close" data-close-modal="images-upload-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.completed-images.uploads.store', $project) }}" enctype="multipart/form-data" class="completed-images-modal-form">
                @csrf
                <input type="hidden" name="form_type" value="images">

                <div class="completed-images-modal-field">
                    <label for="stage_id">Stage</label>
                    <select id="stage_id" name="stage_id" required>
                        <option value="">Select stage</option>
                        @foreach ($completedImageStages as $stage)
                            <option value="{{ $stage->id }}" @selected(old('stage_id') == $stage->id)>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="completed-images-modal-field">
                    <label for="images">Project Images</label>
                    <input id="images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp" multiple required>
                </div>

                <div class="completed-images-modal-actions">
                    <button type="button" class="completed-images-modal-cancel" data-close-modal="images-upload-modal">Cancel</button>
                    <button type="submit" class="completed-images-modal-submit">Upload Images</button>
                </div>
            </form>
        </div>
    </div>

    <div id="completed-images-viewer" class="completed-images-viewer" aria-hidden="true">
        <div class="completed-images-viewer-dialog" role="dialog" aria-modal="true" aria-labelledby="completed-images-viewer-title">
            <div class="completed-images-viewer-topbar">
                <div class="completed-images-viewer-meta">
                    <strong id="completed-images-viewer-title">Image Preview</strong>
                    <span id="completed-images-viewer-caption"></span>
                </div>

                <div class="completed-images-viewer-actions">
                    <span id="completed-images-viewer-stage" class="completed-images-viewer-stage"></span>
                    <button type="button" class="completed-images-viewer-button" data-viewer-action="zoom-out">-</button>
                    <button type="button" class="completed-images-viewer-button" data-viewer-action="zoom-in">+</button>
                    <button type="button" class="completed-images-viewer-button" data-viewer-action="close">Close</button>
                </div>
            </div>

            <div class="completed-images-viewer-frame">
                <button type="button" class="completed-images-viewer-button completed-images-viewer-nav prev" data-viewer-action="prev">Previous</button>
                <img id="completed-images-viewer-image" class="completed-images-viewer-image" src="" alt="Completed image preview">
                <button type="button" class="completed-images-viewer-button completed-images-viewer-nav next" data-viewer-action="next">Next</button>
            </div>

            <div class="completed-images-viewer-controls">
                <span class="completed-images-viewer-meta">
                    <span id="completed-images-viewer-counter"></span>
                </span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modals = document.querySelectorAll('.completed-images-modal');
            const galleryItems = Array.from(document.querySelectorAll('[data-gallery-item]'));
            const viewer = document.getElementById('completed-images-viewer');
            const viewerImage = document.getElementById('completed-images-viewer-image');
            const viewerCaption = document.getElementById('completed-images-viewer-caption');
            const viewerStage = document.getElementById('completed-images-viewer-stage');
            const viewerCounter = document.getElementById('completed-images-viewer-counter');
            const viewerPrevButton = viewer.querySelector('[data-viewer-action="prev"]');
            const viewerNextButton = viewer.querySelector('[data-viewer-action="next"]');
            let viewerIndex = 0;
            let viewerZoom = 1;

            function renderViewerImage() {
                const item = galleryItems[viewerIndex];

                if (!item) {
                    return;
                }

                viewerImage.src = item.dataset.imageSrc;
                viewerImage.alt = item.dataset.imageName || 'Completed image preview';
                viewerCaption.textContent = item.dataset.imageName || 'Image Preview';
                viewerStage.textContent = item.dataset.stageName || 'Stage';
                viewerCounter.textContent = (viewerIndex + 1) + ' / ' + galleryItems.length;
                viewerImage.style.transform = 'scale(' + viewerZoom + ')';
                viewerPrevButton.disabled = galleryItems.length <= 1;
                viewerNextButton.disabled = galleryItems.length <= 1;
            }

            function openViewer(index) {
                viewerIndex = index;
                viewerZoom = 1;
                renderViewerImage();
                viewer.classList.add('is-open');
                viewer.setAttribute('aria-hidden', 'false');
            }

            function closeViewer() {
                viewer.classList.remove('is-open');
                viewer.setAttribute('aria-hidden', 'true');
                viewerImage.src = '';
                viewerZoom = 1;
            }

            function showNextImage() {
                if (!galleryItems.length) {
                    return;
                }

                viewerIndex = (viewerIndex + 1) % galleryItems.length;
                viewerZoom = 1;
                renderViewerImage();
            }

            function showPreviousImage() {
                if (!galleryItems.length) {
                    return;
                }

                viewerIndex = (viewerIndex - 1 + galleryItems.length) % galleryItems.length;
                viewerZoom = 1;
                renderViewerImage();
            }

            function updateZoom(nextZoom) {
                viewerZoom = Math.min(3, Math.max(0.6, nextZoom));
                viewerImage.style.transform = 'scale(' + viewerZoom + ')';
            }

            function openModal(modalId) {
                const modal = document.getElementById(modalId);

                if (!modal) {
                    return;
                }

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal(modalId) {
                const modal = document.getElementById(modalId);

                if (!modal) {
                    return;
                }

                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            document.querySelectorAll('[data-open-modal]').forEach(function (button) {
                button.addEventListener('click', function () {
                    openModal(button.dataset.openModal);
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (button) {
                button.addEventListener('click', function () {
                    closeModal(button.dataset.closeModal);
                });
            });

            galleryItems.forEach(function (item, index) {
                item.addEventListener('click', function () {
                    openViewer(index);
                });
            });

            viewer.querySelectorAll('[data-viewer-action]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const action = button.dataset.viewerAction;

                    if (action === 'close') {
                        closeViewer();
                    }

                    if (action === 'next') {
                        showNextImage();
                    }

                    if (action === 'prev') {
                        showPreviousImage();
                    }

                    if (action === 'zoom-in') {
                        updateZoom(viewerZoom + 0.2);
                    }

                    if (action === 'zoom-out') {
                        updateZoom(viewerZoom - 0.2);
                    }
                });
            });

            modals.forEach(function (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeModal(modal.id);
                    }
                });
            });

            viewer.addEventListener('click', function (event) {
                if (event.target === viewer) {
                    closeViewer();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    modals.forEach(function (modal) {
                        closeModal(modal.id);
                    });

                    closeViewer();
                }

                if (!viewer.classList.contains('is-open')) {
                    return;
                }

                if (event.key === 'ArrowRight') {
                    showNextImage();
                }

                if (event.key === 'ArrowLeft') {
                    showPreviousImage();
                }

                if (event.key === '+' || event.key === '=') {
                    updateZoom(viewerZoom + 0.2);
                }

                if (event.key === '-') {
                    updateZoom(viewerZoom - 0.2);
                }
            });

            @if ($errors->any() && old('form_type') === 'stage')
                openModal('stage-create-modal');
            @elseif ($errors->any() && old('form_type') === 'images')
                openModal('images-upload-modal');
            @endif
        });
    </script>
@endsection
