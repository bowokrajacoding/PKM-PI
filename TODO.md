# Profile Section Fixes

## Issues Identified
1. Profile link goes directly to edit form instead of view page
2. Missing "Edit Profil" button on profile view
3. Field name mismatch causing only NIP to save (Indonesian DB fields vs English form fields)

## Tasks
- [ ] Create proper profile view page (index.blade.php) with profile info and "Edit Profil" button
- [ ] Add index method to ProfileController for profile view
- [ ] Update routes to route /profile to index method
- [ ] Fix field name mismatch in User model (change fillable to English names)
- [ ] Update migration to use English field names
- [ ] Update ProfileUpdateRequest rules to match English field names
- [ ] Test profile saving functionality
