/* =====================================================================
   finder.js  -  Section Finder (visitor)
   ===================================================================== */
async function findSection() {
  const sectionId = fieldValue("section");

  // Take the highlight away from every floor first
  const floors = document.getElementsByClassName("floor");
  for (const floor of floors) {
    floor.className = "floor";
  }

  showElement("finderResult", false);
  showElement("finderHint", true);
  if (sectionId === "") {
    setText("finderHint", "Choose a subject to see where it is.");
    return;
  }

  try {
    const section = await getJson("api/sections.php?id=" + sectionId);
    if (sectionId === fieldValue("section")) {             // the user did not choose another one meanwhile
      showSection(section);
    }
  } catch (error) {
    setText("finderHint", "Could not find the section: " + error.message);
  }
}

function showSection(section) {
  setText("floorName", section.floor);
  setText("placeText", section.name + ": " + section.place);
  setText("tipText", "Tip: " + section.tip);

  const list = document.getElementById("titleList");
  list.innerHTML = "";
  for (const title of section.titles) {
    const item = document.createElement("li");
    item.textContent = title;
    list.appendChild(item);
  }
  showElement("titlesBox", section.titles.length > 0);     // newspapers have no book list

  showElement("finderHint", false);
  showElement("finderResult", true);
  document.getElementById("floor" + section.floor_no).className = "floor here";
}
