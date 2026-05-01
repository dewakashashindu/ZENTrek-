# ZENTrek Responsive Navigation Bar - Setup Guide

## Overview
A unified, responsive navigation bar has been created for all ZENTrek website pages. The navbar is:
- **Responsive** - Automatically adapts to mobile, tablet, and desktop screens
- **Consistent** - Same styling and navigation across all pages
- **User-Friendly** - Features a mobile hamburger menu for small screens
- **Accessible** - Built with Bootstrap 5 for better accessibility

## Files Created

### 1. **navbar.css**
Main CSS file for navbar styling. Contains:
- Navbar container styling with gradient background
- Navigation link hover effects with underline animation
- Authentication button styles (Login/Sign Up)
- Mobile responsive breakpoints for different screen sizes
- Smooth scrolling behavior

### 2. **navbar.html**
Reference HTML file showing the navbar structure. Can be used as a template for updates.

## How It Works

### Navigation Structure
```html
<nav class="navbar navbar-expand-lg navbar-zentrek">
    <!-- Navbar content -->
</nav>
```

The navbar includes:
- **Logo**: "ZENTrek" (links to Home.html)
- **Main Navigation Links**:
  - Home
  - Book Now
  - Guides
  - Availability
  - Feedback
  - News
- **Auth Buttons**:
  - Login button (outlined style)
  - Sign Up button (filled style)

### Mobile Menu
On screens smaller than 992px, the navigation collapses into a hamburger menu button that expands on click.

## Updated Pages

The navbar has been integrated into all main pages:

### Core Pages:
- Home.html
- login.html
- signup.html
- booking_test.html
- payment.html

### Secondary Pages:
- guidebios.html
- guidesbook.html (News)
- feedbackf.html
- thank.html

### Experience Pages:
- exCentral.html
- exColombo.html
- exCultural.html
- exEastern.html
- exNorthern.html
- exSabara.html
- exSouthern.html
- exWild.html

## Color Scheme

- **Primary Color**: #1a1a1a (Dark Gray/Black)
- **Secondary Color**: #ff6b35 (Orange)
- **Hover Color**: #ff8c55 (Light Orange)
- **Text Light**: #ffffff (White)

## Responsive Breakpoints

1. **Desktop (992px and above)**
   - Full horizontal navigation
   - Links with underline hover effect
   - Buttons inline

2. **Tablet (768px - 992px)**
   - Hamburger menu appears
   - Navigation items stack vertically
   - Buttons stack vertically

3. **Mobile (576px and below)**
   - Compact hamburger menu
   - Smaller font sizes
   - Optimized button sizes

## Adding Navbar to New Pages

To add the navbar to a new page:

1. **Add CSS Link** in the `<head>` section:
```html
<link rel="stylesheet" href="navbar.css">
```

2. **Copy Navbar HTML** at the beginning of `<body>`:
```html
<nav class="navbar navbar-expand-lg navbar-zentrek">
    <div class="container-fluid">
        <a class="navbar-brand" href="Home.html">ZENTrek</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="Home.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="booking_test.html">Book Now</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="guidebios.html">Guides</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="availability.php">Availability</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="feedbackf.html">Feedback</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="guidesbook.html">News</a>
                </li>
            </ul>
            <div class="auth-buttons">
                <a href="login.html" class="btn-login">Login</a>
                <a href="signup.html" class="btn-signup">Sign Up</a>
            </div>
        </div>
    </div>
</nav>
```

3. **Set Active Link** - Add `active` class to the current page link:
```html
<a class="nav-link active" aria-current="page" href="current-page.html">Current Page</a>
```

## Customization

### Change Colors
Edit the CSS variables in **navbar.css**:
```css
:root {
    --primary-color: #1a1a1a;      /* Change navbar background */
    --secondary-color: #ff6b35;    /* Change accent color */
    --text-light: #ffffff;         /* Change text color */
    --hover-color: #ff8c55;        /* Change hover color */
}
```

### Modify Navigation Links
Edit the navigation links in the `<ul class="navbar-nav">` section. Update both:
- The display text
- The `href` attribute pointing to the correct page

### Adjust Responsive Breakpoints
Modify the `@media` queries in **navbar.css**:
```css
@media (max-width: 992px) { /* Tablet and below */ }
@media (max-width: 768px) { /* Smaller tablets */ }
@media (max-width: 576px) { /* Mobile phones */ }
```

## Browser Compatibility

The navbar works on:
- Chrome/Edge (latest versions)
- Firefox (latest versions)
- Safari (latest versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Dependencies

Required libraries (already included in your pages):
- **Bootstrap 5.1.1** - For navbar structure and responsiveness
- **jQuery 3.5.1** - For Bootstrap functionality (if needed for other elements)

## Testing

To verify the navbar works properly:

1. **Desktop**: Open any page and verify all navigation links display horizontally
2. **Tablet**: Resize browser to 768px width - hamburger menu should appear
3. **Mobile**: Resize to ~375px width - menu should be fully optimized
4. **Links**: Click each link to verify they navigate to correct pages
5. **Hover Effects**: Hover over links to see underline animation
6. **Buttons**: Test Login/Sign Up button clicks

## Troubleshooting

### Navbar not appearing?
- Ensure `navbar.css` is linked in the `<head>` before other CSS files
- Check that Bootstrap 5 CDN link is present

### Links not working?
- Verify file paths are correct (use relative paths like "Home.html")
- Check that all referenced pages exist

### Mobile menu not expanding?
- Ensure Bootstrap JavaScript is loaded (via CDN)
- Check browser console for JavaScript errors

### Styling conflicts?
- If existing CSS conflicts with navbar, use `!important` in navbar.css
- Or adjust existing page CSS specificity

## Future Maintenance

When updating the navbar:
1. Update **navbar.html** as reference
2. Modify **navbar.css** for styling changes
3. Update all HTML pages with new navbar code
4. Test on multiple devices before deploying

## Support

For issues or questions about the navbar implementation, refer to:
- Bootstrap documentation: https://getbootstrap.com/docs/5.1/
- Responsive design principles: https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design
