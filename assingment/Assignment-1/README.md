# Programming Assignment 1

This Web Programming Lab assignment is Shubham Kumar’s three-page student portfolio. Home introduces the student and links to the Resume and Bio-data. The Resume presents education, skills, and projects. Bio-data contains personal, language, and education tables.

## Technologies and features

- Semantic HTML provides page structure, navigation, and table headers.
- CSS Grid arranges page sections and Flexbox aligns navigation and buttons. Media queries adapt the layout to small screens and hide navigation and controls when printing.
- Vanilla JavaScript opens the browser’s print dialog from the Bio-data page.
- A local copy of jQuery 3.7.1 loads before `script.js` on the Resume. It toggles the portfolio project details and keeps the button label and `aria-expanded` state in sync. The details are readable if jQuery is unavailable. [jQuery releases](https://releases.jquery.com/jquery/)

## Folder structure

```text
programming-assignment-1/
├── index.html
├── resume.html
├── biodata.html
├── style.css
├── script.js
├── jquery.min.js
└── README.md
```

## Open locally

1. Extract the ZIP if you downloaded it.
2. Keep the seven files together and double-click `index.html`. The site uses local assets and runs offline in a browser.
3. Use the navigation to open **Resume** and **Bio-data**. Try **Show project details** on the Resume. On Bio-data, use **Print / Save PDF** and select **Save as PDF** in the browser’s print dialog to save a copy.

To test over HTTP, run `python -m http.server 8000 --bind 127.0.0.1` from inside `programming-assignment-1`. Open `http://127.0.0.1:8000/` to load Home. Stop the server with **Ctrl+C**.

## Edit and review details before publishing

| File | What to edit |
| --- | --- |
| `index.html` | Name, degree, introduction, education, and location on the Home page. Update the initials and the accessible label in the photo placeholder. |
| `resume.html` | Email, career objective, projects, education, and technical skills. |
| `biodata.html` | Personal details, languages, educational background, and declaration. |
| All three HTML files | Name in each page’s title, navigation, and footer. Update the initials next to the navigation name. |

The public contact address on the Resume and Bio-data pages is `shubham3763100@gmail.com`. Update it in both pages if it changes. Project descriptions reflect the details supplied for this assignment; revise them if the implementation changes.

Review the profile and public email address for accuracy before publishing. GitHub Pages makes the published site public. Keep passwords, keys, identification numbers, residential addresses, and confidential material out of the site and repository. [GitHub Pages publishing settings](https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site)

To add your own profile photo, copy it into this folder as `profile.jpg` and replace the `div` with `class="portrait"` in `index.html`, including the initials inside it, with `<img class="portrait" src="profile.jpg" alt="Portrait of Your Name">`. Upload the photo alongside the other files when publishing.

## Test locally

1. From each page, follow the **Home**, **Resume**, and **Bio-data** navigation links. Check the Home page’s two action links and the current-page indicator.
2. Use **Tab** to find **Skip to content** and press **Enter** to move focus to the main content. On the Resume, use **Enter** and **Space** to expand and collapse the project details repeatedly.
3. Test Bio-data’s **Print / Save PDF** button. Check the print preview for the profile, tables, and declaration.
4. In browser developer tools, test widths of 320, 375, 768, 1024, and 1440 pixels. Check that the navigation, headings, and tables fit without horizontal scrolling. Check the Console and Network panels for script errors and missing files.
5. To simulate a GitHub Pages project URL, stop the first server and run the same command from the parent of `programming-assignment-1`. Visit `http://127.0.0.1:8000/programming-assignment-1/` and repeat the navigation and asset checks. Stop the local server with **Ctrl+C**.

## Publish with GitHub Pages

1. Keep this folder at `assingment/Assignment-1` in the existing `sem5wdlab` repository. The repository includes a workflow at `.github/workflows/deploy-pages.yml` that publishes only this portfolio.
2. In GitHub, open **Settings → Pages** and set **Build and deployment → Source** to **GitHub Actions**. This one-time setting is required before the workflow can deploy.
3. After the workflow succeeds, the portfolio Home page will be at `https://shubhamxgit.github.io/sem5wdlab/`. Visit Resume and Bio-data from the navigation and submit this URL.

[GitHub Pages publishing instructions](https://docs.github.com/en/pages/getting-started-with-github-pages/configuring-a-publishing-source-for-your-github-pages-site)
