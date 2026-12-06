// Runs Template/Tag/UsertickTag.web.js as Matomo Tag Manager does (the file returns the tag's constructor), against a
// small stand-in document, so its behaviour is checked without a Matomo.
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { test } from "node:test";

const source = readFileSync(new URL("../Template/Tag/UsertickTag.web.js", import.meta.url), "utf8");
const ID = "123e4567-e89b-42d3-a456-426614174000";

function fire(siteId, existing = []) {
  const appended = [];
  const document = {
    head: { appendChild: (node) => appended.push(node) },
    documentElement: { appendChild: (node) => appended.push(node) },
    createElement: (tag) => ({ tag, async: false, src: "" }),
    querySelector: (selector) => (selector.includes("cdn.usertick.com/s/") && existing.length ? existing[0] : null),
  };
  // In parentheses, so the file's leading comment can't end the return statement.
  const Tag = new Function("document", `return (${source.trim().replace(/;\s*$/, "")})`)(document);
  const parameters = { get: (name) => (name === "usertickSiteId" ? siteId : undefined) };
  new Tag(parameters, {}).fire();
  return appended;
}

test("fire adds the site's Usertick file, async, with the ID in lower case", () => {
  assert.deepEqual(fire(` ${ID.toUpperCase()} `), [{ tag: "script", async: true, src: `https://cdn.usertick.com/s/${ID}.js` }]);
});

test("a variable that resolves to the whole install code adds the file with the ID from it", () => {
  const code = `<script async src="https://cdn.usertick.com/s/${ID.toUpperCase()}.js"></script>`;
  assert.deepEqual(fire(code), [{ tag: "script", async: true, src: `https://cdn.usertick.com/s/${ID}.js` }]);
});

test("a value that isn't a site ID adds nothing", () => {
  for (const value of ["", "usertick", `${ID}x`, undefined]) assert.deepEqual(fire(value), []);
});

test("a page that already loads Usertick doesn't get a second copy", () => {
  assert.deepEqual(fire(ID, [{}]), []);
});
