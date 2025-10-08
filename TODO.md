# TODO: Improve Dokumentasi Fisik in KIB Forms

## Overview
Enhance the "Dokumentasi Fisik" section in KIB B, C&D, E forms to allow uploading up to 10 photos with total size max 5MB, with gallery view and individual photo deletion.

## Tasks
- [x] Update form-kib-b.php
  - [x] Modify documentTemplates for 'dokumentasi': change max to 10, update description
  - [x] Update handleFileUpload: validate total size <=5MB instead of per file
  - [x] Enhance UI: show thumbnails/list of uploaded photos with individual delete buttons
  - [x] Modify viewFile: show gallery modal with all photos
  - [x] Modify deleteFile: allow deleting individual photos
- [x] Update form-kib-c-d.php (similar changes)
- [ ] Update form-kib-e.php (similar changes)
- [ ] Test functionality: upload multiple photos, check limits, view gallery, delete individual photos
- [ ] Verify process files handle multiple uploads correctly (should already work)

## Notes
- KIB F does not have "dokumentasi" section, so no changes needed.
- Process files already support multiple files.
- Use Bootstrap modal for gallery view.
