import { isFaqSelectedElsewhere } from "../../src/admin/modules/faq-select-utils"

describe("isFaqSelectedElsewhere", () => {
  it("detects a FAQ selected in another row", () => {
    expect(isFaqSelectedElsewhere(["12", "34"], "34", "12")).toBe(true)
  })

  it("does not report the current row as a duplicate", () => {
    expect(isFaqSelectedElsewhere(["12"], "12", "12")).toBe(false)
  })

  it("ignores an empty selection", () => {
    expect(isFaqSelectedElsewhere(["12"], "", "12")).toBe(false)
  })
})
