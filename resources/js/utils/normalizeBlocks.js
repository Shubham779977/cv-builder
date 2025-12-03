// resources/js/utils/normalizeBlocks.js
export function normalizeBlocks(blocks = []) {
  if (!Array.isArray(blocks)) return [];

  return blocks.map(block => {
    let data = block.block_data;

    try {
      if (typeof data === "string") {
        data = JSON.parse(data);
      }
    } catch (e) {
      console.warn("Invalid JSON for block_data:", block.block_type, data);
      data = [];
    }
    if (block.block_type === "personal_details") {
  if (Array.isArray(data) && data.length > 0 && Array.isArray(data[0])) {
    // Ensure first index (Your Name) + rest are preserved
    return {
      ...block,
      heading: "", // heading yaha blank hi rakho
      block_data: [ 
        [
          data[0][0] || "",  // Your Name
          data[0][1] || "",  // Address
          data[0][2] || "",  // LinkedIn
          data[0][3] || "",  // Phone
          data[0][4] || ""   // Email
        ]
      ]
    };
  }
  return {
    ...block,
    heading: "",
    block_data: data || []
  };
}


    let heading = "";
    if (Array.isArray(data) && data.length > 0 && Array.isArray(data[0])) {
      heading = data[0][0];            // First element = heading
      const rest = data[0].slice(1);   // Remaining

      if (block.block_type === "education") {
        const pairs = [];
        for (let i = 0; i < rest.length; i += 2) {
          if (rest[i]) pairs.push([rest[i], rest[i + 1] || ""]);
        }
        return {
          ...block,
          heading,
          block_data: pairs
        };
      }

      return {
        ...block,
        heading,
        block_data: [rest]
      };
    }

    return {
      ...block,
      heading,
      block_data: data || []
    };
  });
}


// normalizeBlocks.js
// normalizeBlocks.js
// export function normalizeBlocks(blocks = []) {
//   const normalized = []
//   blocks.forEach(block => {
//     const b = { ...block }
//     b.block_data = normalizeBlockData(b)
//     if (Array.isArray(b.block_data) && b.block_data.length === 0) return
//     normalized.push(b)
//   })
//   return normalized
// }

// function isMeaningfulString(s) {
//   if (s == null) return false
//   if (typeof s !== 'string') return true
//   return s.replace(/\s|\u00A0/g, '').length > 0
// }

// function normalizeBlockData(block) {
//   let data = block.block_data || []
//   if (Array.isArray(data)) {
//     data = data
//       .flatMap(item => (typeof item === 'string' ? item.split(/\r?\n/) : [item]))
//       .map(s => (typeof s === 'string' ? s.trim() : s))
//       .filter(s => isMeaningfulString(s))
//   }
//   return data
// }
