@extends('layouts.dashboard')

@section('content')
    <style>
        .documents-page {
            display: grid;
            gap: 22px;
            padding: 26px;
        }

        .documents-alert {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(72, 160, 117, 0.12);
            border: 1px solid rgba(72, 160, 117, 0.22);
            color: #1c6a46;
            font-weight: 700;
        }

        .documents-error {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(181, 53, 53, 0.08);
            border: 1px solid rgba(181, 53, 53, 0.16);
            color: #8f1f1f;
            font-weight: 700;
        }

        .documents-head,
        .documents-toolbar,
        .documents-modal-head,
        .documents-modal-actions,
        .documents-viewer-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .documents-head h3,
        .documents-toolbar h4,
        .documents-modal-head h4,
        .documents-viewer-head h4 {
            margin: 0;
        }

        .documents-head p,
        .documents-toolbar p,
        .documents-modal-head p,
        .documents-viewer-head p {
            margin: 10px 0 0;
            color: rgba(63, 42, 24, 0.72);
            line-height: 1.7;
        }

        .documents-back,
        .documents-button,
        .documents-modal-cancel,
        .documents-modal-submit,
        .documents-viewer-button,
        .documents-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 16px;
            padding: 11px 16px;
            font: inherit;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
        }

        .documents-back,
        .documents-modal-cancel,
        .documents-viewer-button {
            background: rgba(109, 71, 38, 0.1);
            color: #6d4726;
        }

        .documents-button,
        .documents-modal-submit,
        .documents-card-action {
            background: linear-gradient(135deg, #f6df8e, #e9c765);
            color: #6d4726;
            box-shadow: 0 10px 20px rgba(180, 140, 58, 0.16);
        }

        .documents-shell {
            display: grid;
            gap: 18px;
            padding: 22px;
            border-radius: 24px;
            border: 1px solid rgba(124, 81, 35, 0.14);
            background: linear-gradient(180deg, rgba(255, 251, 244, 0.96), rgba(255, 246, 230, 0.92));
            box-shadow: 0 18px 34px rgba(109, 71, 38, 0.08);
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .document-card {
            display: grid;
            gap: 14px;
            padding: 16px;
            border-radius: 22px;
            border: 1px solid rgba(109, 71, 38, 0.12);
            background: rgba(255, 255, 255, 0.8);
        }

        .document-preview-button {
            border: 0;
            padding: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .document-preview-image,
        .document-preview-pdf {
            width: 100%;
            height: 220px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(109, 71, 38, 0.08);
            background: #fbf3e8;
        }

        .document-preview-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .document-preview-pdf {
            display: grid;
            place-items: center;
            gap: 10px;
            padding: 18px;
            color: #6d4726;
            background: linear-gradient(145deg, #fff4e8, #efd9b6);
        }

        .document-preview-pdf strong {
            font-size: 1.1rem;
            letter-spacing: 0.06em;
        }

        .document-copy {
            display: grid;
            gap: 8px;
        }

        .document-copy h5,
        .document-copy p {
            margin: 0;
        }

        .document-copy h5 {
            font-size: 1rem;
            color: #4c3420;
        }

        .document-copy p {
            color: rgba(76, 52, 32, 0.72);
            font-size: 0.84rem;
            word-break: break-word;
        }

        .document-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .documents-empty {
            padding: 24px;
            border-radius: 20px;
            border: 1px dashed rgba(124, 81, 35, 0.22);
            background: rgba(255, 252, 246, 0.72);
            color: rgba(76, 52, 32, 0.74);
        }

        .documents-modal,
        .documents-viewer {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(47, 30, 16, 0.42);
            z-index: 80;
        }

        .documents-viewer {
            background: rgba(33, 22, 14, 0.9);
            z-index: 120;
        }

        .documents-modal.is-open,
        .documents-viewer.is-open {
            display: flex;
        }

        .documents-modal-dialog,
        .documents-viewer-dialog {
            width: min(100%, 560px);
            display: grid;
            gap: 18px;
            padding: 24px;
            border-radius: 24px;
            background: linear-gradient(180deg, #fffaf1, #f8ecd2);
            box-shadow: 0 30px 60px rgba(47, 30, 16, 0.2);
        }

        .documents-viewer-dialog {
            width: min(100%, 1100px);
            background: linear-gradient(180deg, #1f1812, #2a2018);
            color: #fff5e8;
        }

        .documents-modal-close {
            border: 0;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(109, 71, 38, 0.08);
            color: #6d4726;
            font: inherit;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
        }

        .documents-modal-form,
        .documents-modal-field {
            display: grid;
            gap: 8px;
        }

        .documents-modal-field label {
            color: rgba(63, 42, 24, 0.64);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .documents-modal-field input {
            width: 100%;
            border: 1px solid rgba(124, 81, 35, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            background: #fffdf8;
            color: #4f3824;
            font: inherit;
        }

        .documents-viewer-frame {
            min-height: 70vh;
            border-radius: 24px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            display: grid;
            place-items: center;
        }

        .documents-viewer-frame img,
        .documents-viewer-frame iframe {
            width: 100%;
            height: 70vh;
            border: 0;
        }

        .documents-viewer-frame img {
            object-fit: contain;
            background: rgba(255, 255, 255, 0.02);
        }

        @media (max-width: 920px) {
            .documents-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 720px) {
            .documents-page {
                padding: 18px;
            }

            .documents-head,
            .documents-toolbar,
            .documents-modal-head,
            .documents-modal-actions,
            .documents-viewer-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .documents-grid {
                grid-template-columns: 1fr;
            }

            .documents-viewer-frame,
            .documents-viewer-frame img,
            .documents-viewer-frame iframe {
                height: 52vh;
                min-height: 52vh;
            }
        }
    </style>

    <div class="documents-page">
        @if (session('status'))
            <div class="documents-alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="documents-error">{{ $errors->first() }}</div>
        @endif

        <div class="documents-head">
            <div>
                <h3>{{ $project->name }} Documents Upload</h3>
                <p>Upload project files, then preview image and PDF documents directly from this page.</p>
            </div>

            <a href="{{ $backUrl }}" class="documents-back">Back to Project</a>
        </div>

        <section class="documents-shell">
            <div class="documents-toolbar">
                <div>
                    <h4>Project Document Library</h4>
                    <p>Add a title, upload a document, and preview it from the saved cards below.</p>
                </div>

                <button type="button" class="documents-button" data-open-modal="document-upload-modal">Add Document</button>
            </div>

            @if ($documents->count())
                <div class="documents-grid">
                    @foreach ($documents as $document)
                        @php
                            $fileUrl = route('dashboard.projects.documents.file', [$project, $document]);
                            $isPdf = strtolower((string) $document->file_type) === 'pdf';
                            $isImage = in_array(strtolower((string) $document->file_type), ['jpg', 'jpeg', 'png', 'webp'], true);
                        @endphp
                        <article class="document-card">
                            <button
                                type="button"
                                class="document-preview-button"
                                data-document-preview
                                data-document-src="{{ $fileUrl }}"
                                data-document-title="{{ $document->title }}"
                                data-document-name="{{ $document->file_name }}"
                                data-document-type="{{ $isPdf ? 'pdf' : 'image' }}"
                            >
                                @if ($isImage)
                                    <div class="document-preview-image">
                                        <img src="{{ $fileUrl }}" alt="{{ $document->title }}" loading="lazy">
                                    </div>
                                @else
                                    <div class="document-preview-pdf">
                                        <strong>PDF</strong>
                                        <span>Click to preview document</span>
                                    </div>
                                @endif
                            </button>

                            <div class="document-copy">
                                <h5>{{ $document->title }}</h5>
                                <p>{{ $document->file_name }}</p>
                            </div>

                            <div class="document-actions">
                                <button
                                    type="button"
                                    class="documents-card-action"
                                    data-document-preview
                                    data-document-src="{{ $fileUrl }}"
                                    data-document-title="{{ $document->title }}"
                                    data-document-name="{{ $document->file_name }}"
                                    data-document-type="{{ $isPdf ? 'pdf' : 'image' }}"
                                >
                                    Preview
                                </button>
                                <a href="{{ $fileUrl }}" class="documents-viewer-button" target="_blank" rel="noopener">Open File</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="documents-empty">No documents uploaded yet. Click `Add Document` to save the first file.</div>
            @endif
        </section>
    </div>

    <div id="document-upload-modal" class="documents-modal" aria-hidden="true">
        <div class="documents-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="document-upload-title">
            <div class="documents-modal-head">
                <div>
                    <h4 id="document-upload-title">Add Document</h4>
                    <p>Enter the document title and upload an image or PDF file.</p>
                </div>

                <button type="button" class="documents-modal-close" data-close-modal="document-upload-modal">X</button>
            </div>

            <form method="POST" action="{{ route('dashboard.projects.documents.store', $project) }}" enctype="multipart/form-data" class="documents-modal-form">
                @csrf

                <div class="documents-modal-field">
                    <label for="title">Document Title</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required>
                </div>

                <div class="documents-modal-field">
                    <label for="document_file">Document File</label>
                    <input id="document_file" name="document_file" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp" required>
                </div>

                <div class="documents-modal-actions">
                    <button type="button" class="documents-modal-cancel" data-close-modal="document-upload-modal">Cancel</button>
                    <button type="submit" class="documents-modal-submit">Upload Document</button>
                </div>
            </form>
        </div>
    </div>

    <div id="document-preview-viewer" class="documents-viewer" aria-hidden="true">
        <div class="documents-viewer-dialog" role="dialog" aria-modal="true" aria-labelledby="document-preview-title">
            <div class="documents-viewer-head">
                <div>
                    <h4 id="document-preview-title">Document Preview</h4>
                    <p id="document-preview-caption"></p>
                </div>

                <div class="document-actions">
                    <a id="document-preview-open" href="#" class="documents-card-action" target="_blank" rel="noopener">Open in New Tab</a>
                    <button type="button" class="documents-viewer-button" data-close-viewer>Close</button>
                </div>
            </div>

            <div class="documents-viewer-frame" id="document-preview-frame"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const uploadModal = document.getElementById('document-upload-modal');
            const viewer = document.getElementById('document-preview-viewer');
            const viewerFrame = document.getElementById('document-preview-frame');
            const viewerCaption = document.getElementById('document-preview-caption');
            const viewerOpenLink = document.getElementById('document-preview-open');

            function openUploadModal() {
                uploadModal.classList.add('is-open');
                uploadModal.setAttribute('aria-hidden', 'false');
            }

            function closeUploadModal() {
                uploadModal.classList.remove('is-open');
                uploadModal.setAttribute('aria-hidden', 'true');
            }

            function openViewer(button) {
                const src = button.dataset.documentSrc;
                const title = button.dataset.documentTitle || 'Document Preview';
                const fileName = button.dataset.documentName || '';
                const type = button.dataset.documentType || 'image';

                viewerCaption.textContent = title + (fileName ? ' - ' + fileName : '');
                viewerOpenLink.href = src;
                viewerFrame.innerHTML = '';

                if (type === 'pdf') {
                    const iframe = document.createElement('iframe');
                    iframe.src = src;
                    iframe.title = title;
                    viewerFrame.appendChild(iframe);
                } else {
                    const image = document.createElement('img');
                    image.src = src;
                    image.alt = title;
                    viewerFrame.appendChild(image);
                }

                viewer.classList.add('is-open');
                viewer.setAttribute('aria-hidden', 'false');
            }

            function closeViewer() {
                viewer.classList.remove('is-open');
                viewer.setAttribute('aria-hidden', 'true');
                viewerFrame.innerHTML = '';
                viewerOpenLink.href = '#';
            }

            document.querySelectorAll('[data-open-modal]').forEach(function (button) {
                button.addEventListener('click', openUploadModal);
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (button) {
                button.addEventListener('click', closeUploadModal);
            });

            document.querySelectorAll('[data-document-preview]').forEach(function (button) {
                button.addEventListener('click', function () {
                    openViewer(button);
                });
            });

            document.querySelectorAll('[data-close-viewer]').forEach(function (button) {
                button.addEventListener('click', closeViewer);
            });

            uploadModal.addEventListener('click', function (event) {
                if (event.target === uploadModal) {
                    closeUploadModal();
                }
            });

            viewer.addEventListener('click', function (event) {
                if (event.target === viewer) {
                    closeViewer();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeUploadModal();
                    closeViewer();
                }
            });

            @if ($errors->any())
                openUploadModal();
            @endif
        });
    </script>
@endsection
