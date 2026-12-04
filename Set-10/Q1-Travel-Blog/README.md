# Set 10 · Q1 · Travel Blog

## Objective

Document sample trips with categorized travel articles, a clickable destination map, photo slideshows and reader discussion.

## Features

- Featured and recent articles, with location and topic filters
- Travel guides, food experiences, destination notes and cultural observations
- Local map with clickable destination markers
- Separate article views with gallery thumbnails and a manual slideshow
- Reader comments and questions stored in the browser

## Technology and files

HTML5, CSS, plain JavaScript and localStorage. `index.html` is the entry point. `assets/js/blog.js` contains sample article data and interactions. `assets/images/` contains original sample destination illustrations.

## Run

Open `index.html` in a current browser. For consistent localStorage behaviour, start a local web server in this folder with `python3 -m http.server 8000 --bind 127.0.0.1` and open [localhost:8000](http://localhost:8000/). Python is only needed when running that optional server. This experiment has no demo accounts.

## Demonstrate

Select Ooty on the map, open the Botanical Garden article, and click an image to open the slideshow. Move to the next image, add a reader question and refresh to check it persists.

## Expected result and troubleshooting

The selected destination shows only related articles. Comments persist in the same browser and origin. If the browser disables localStorage for local files, use the optional HTTP server. To reset comments, clear this site's browser data or delete the `csa45-travel-comments-v1` entry in localStorage.
