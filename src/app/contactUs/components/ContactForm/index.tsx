"use client"

import { FormEventHandler, useState } from 'react'

const index = () => {
  const [ contact, setContact ] = useState<{
    firstName: string;
    lastName: string;
    email: string;
    title: string;
    message: string;
  }>({
    firstName: '',
    lastName: '',
    email: '',
    title: '',
    message: ''
  })

  const handleSubmit:FormEventHandler = (e: React.FormEvent<HTMLInputElement>) => {
    e.preventDefault()
    console.log(contact)
  }

  return (
    <section className='container mx-auto px-5 py-10'>
        <div className="w-full max-w-md mx-auto">
            <h1 className="font-roboto text-2xl font-bold text-center text-[#333333] mb-8">
                Contact Us
            </h1>
            <form onSubmit={handleSubmit} action={"#"}>
                <div className="flex flex-row w-full gap-x-10">
                    <div className="flex flex-col mb-6 w-full">
                        <label htmlFor="firstName" className="text-[#333333] font-semibold block">First Name</label>
                        <input 
                            type="text"  
                            id="firstName" 
                            onChange={e => setContact({ ...contact, firstName: e.target.value })}
                            placeholder='Enter First Name'
                            className={`placeholder:text-[#c4c4c4] text-[#c4c4c4] mt-3 rounded-lg px-5 py-4 font-semibold block
                            outline-none border ${contact.firstName?.length >= 6 && "border-green-500"}`}
                        />
                    </div>
                    <div className="flex flex-col mb-6 w-full">
                        <label htmlFor="lastName" className="text-[#333333] font-semibold block">Last Name</label>
                        <input 
                            type="text"  
                            id="lastName" 
                            onChange={e => setContact({ ...contact, lastName: e.target.value})}
                            placeholder='Enter Last Name'
                            className={`placeholder:text-[#c4c4c4] text-[#c4c4c4] mt-3 rounded-lg px-5 py-4 font-semibold block
                            outline-none border ${contact.lastName?.length >= 6 && "border-green-500"}`}
                        />
                    </div>
                </div>
                
                <div className="flex flex-col mb-6 w-full">
                    <label htmlFor="email" className="text-[#333333] font-semibold block">Email Address</label>
                    <input 
                        type="email"  
                        id="email" 
                        onChange={e => setContact({ ...contact, email: e.target.value})}
                        placeholder='Enter Email Address'
                        className={`placeholder:text-[#c4c4c4] text-[#c4c4c4] mt-3 rounded-lg px-5 py-4 w-[32.7rem] font-semibold block
                        outline-none border ${contact.email?.includes('@') && "border-green-500"}`}
                    />
                </div>
                <div className="flex flex-col mb-6 w-full">
                    <label htmlFor="title" className="text-[#333333] font-semibold block">Title</label>
                    <input 
                        type="text"  
                        id="title" 
                        onChange={e => setContact({ ...contact, title: e.target.value})}
                        placeholder='Enter Title'
                        className={`placeholder:text-[#c4c4c4] text-[#c4c4c4] mt-3 rounded-lg px-5 py-4 w-[32.7rem] font-semibold block
                        outline-none border ${contact.title?.length >= 6 && "border-green-500"}`}
                    />
                </div>
                <div className="flex flex-col mb-6 w-full">
                    <label htmlFor="message" className="text-[#333333] font-semibold block">Message</label>
                    <textarea 
                        id="lastName" 
                        onChange={e => setContact({ ...contact, message: e.target.value})}
                        placeholder='Drop a message'
                        className={`placeholder:text-[#c4c4c4] text-[#c4c4c4] mt-3 rounded-lg px-5 py-4 w-[32.7rem] font-semibold block
                        outline-none border ${contact.message?.length >= 6 && "border-green-500"}`}
                    />
                </div>

                <div className="justify-center mx-auto">
                    <button 
                        type='submit' 
                        disabled={!contact.firstName || !contact.lastName || !contact.email || !contact.message || !contact.title}
                        className='bg-[#025750] text-white font-bold w-[50%] text-lg py-4 rounded-lg my-6 disabled:opacity-70 disabled:cursor-not-allowed'
                    >
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </section>    
  )
}

export default index