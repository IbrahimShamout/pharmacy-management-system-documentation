# M4 - Code and Interface Documentation

Contents:
- `documented_source/` - the 27 PHP scripts with a Doxygen/PHPDoc header comment on every file (plus the `filtertable` function). Behaviour is unchanged; comments were only added.
- `M4_Module_Interface_Specification.md` - replaces OpenAPI (the system has no API).
- `Doxyfile` - configuration for the automatic generator.

Generate the HTML documentation (requires Doxygen):

    doxygen Doxyfile

The output is written to `docs/html/index.html`. To publish: commit the `docs/html` folder and enable GitHub Pages (Settings > Pages > Deploy from branch, folder /docs), or change OUTPUT_DIRECTORY to `docs` and HTML_OUTPUT to `.` first.

Status: comments were written from code reading. The Doxygen run and the PHP syntax check of the commented files were not performed in the preparation environment.
Note: the upstream project has no license file; the commented source copies are for course documentation.
